package com.immopremium.app.ui.properties

import android.content.Intent
import android.net.Uri
import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.RecyclerView
import com.bumptech.glide.Glide
import com.immopremium.app.R
import com.immopremium.app.data.MockData
import com.immopremium.app.data.SessionManager
import com.immopremium.app.data.toProperty
import com.immopremium.app.databinding.ActivityPropertyDetailBinding
import com.immopremium.app.databinding.ItemImagePagerBinding
import com.immopremium.app.model.Property
import com.immopremium.app.model.TransactionType
import com.immopremium.app.network.RetrofitClient
import kotlinx.coroutines.launch

class PropertyDetailActivity : AppCompatActivity() {

    private lateinit var binding: ActivityPropertyDetailBinding
    private lateinit var sessionManager: SessionManager
    private var property: Property? = null
    private var isFavorite = false

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityPropertyDetailBinding.inflate(layoutInflater)
        setContentView(binding.root)

        sessionManager = SessionManager(this)

        val propertyId = intent.getStringExtra("PROPERTY_ID")
        loadProperty(propertyId)

        setupToolbar()
    }

    private fun loadProperty(id: String?) {
        val numericId = id?.toIntOrNull()
        if (numericId != null) {
            lifecycleScope.launch {
                try {
                    val response = RetrofitClient.api.getProperty(numericId)
                    if (response.isSuccessful && response.body()?.success == true) {
                        property = response.body()?.data?.property?.toProperty()
                        if (property != null) {
                            displayPropertyDetails()
                            checkIfFavorite()
                            setupButtons()
                            return@launch
                        }
                    }
                } catch (e: Exception) { }
                
                loadFromMock(id)
            }
        } else {
            loadFromMock(id)
        }
    }

    private fun loadFromMock(id: String?) {
        property = MockData.getById(id ?: "")
        if (property == null) {
            finish()
        } else {
            displayPropertyDetails()
            setupButtons()
        }
    }

    private fun setupToolbar() {
        setSupportActionBar(binding.toolbar)
        supportActionBar?.setDisplayHomeAsUpEnabled(true)
        supportActionBar?.title = ""
        binding.toolbar.setNavigationOnClickListener { finish() }
    }

    private fun displayPropertyDetails() {
        property?.let { p ->
            binding.apply {
                textViewTitle.text = p.title
                textViewPrice.text = p.formattedPrice()
                textViewAddress.text = "${p.city}, ${p.address}"
                textViewDescription.text = p.description
                
                textViewSurface.text = "${p.surface} m²"
                textViewRooms.text = "${p.rooms} Pièces"
                textViewBedrooms.text = "${p.bedrooms} Chambres"
                textViewBathrooms.text = "${p.bathrooms} SDB"

                textViewTransactionBadge.text = p.transactionLabel()
                val badgeDrawable = if (p.transactionType == TransactionType.SALE) {
                    R.drawable.badge_sale
                } else {
                    R.drawable.badge_rent
                }
                textViewTransactionBadge.setBackgroundResource(badgeDrawable)

                chipParking.visibility = if (p.hasParking) View.VISIBLE else View.GONE
                chipGarden.visibility = if (p.hasGarden) View.VISIBLE else View.GONE
                chipPool.visibility = if (p.hasPool) View.VISIBLE else View.GONE

                textViewAgentName.text = p.agentName

                val imageAdapter = ImagePagerAdapter(p.images)
                viewPagerImages.adapter = imageAdapter
                dotsIndicator.attachTo(viewPagerImages)
            }
        }
    }

    private fun setupButtons() {
        binding.buttonFavorite.setOnClickListener {
            toggleFavorite()
        }

        binding.buttonContact.setOnClickListener {
            property?.let { p ->
                val intent = Intent(Intent.ACTION_DIAL).apply {
                    data = Uri.parse("tel:${p.agentPhone}")
                }
                startActivity(intent)
            }
        }

        binding.buttonVisit.setOnClickListener {
            Toast.makeText(this, "Demande de visite envoyée", Toast.LENGTH_LONG).show()
        }
    }

    private fun checkIfFavorite() {
        lifecycleScope.launch {
            val token = sessionManager.getToken() ?: return@launch
            try {
                val response = RetrofitClient.api.getFavorites(sessionManager.bearerToken(token))
                if (response.isSuccessful) {
                    val favorites = response.body()?.data?.favorites ?: emptyList()
                    isFavorite = favorites.any { it.property.id.toString() == property?.id }
                    updateFavoriteIcon()
                }
            } catch (e: Exception) { }
        }
    }

    private fun toggleFavorite() {
        lifecycleScope.launch {
            val token = sessionManager.getToken()
            if (token.isNullOrEmpty()) {
                Toast.makeText(this@PropertyDetailActivity, "Connectez-vous pour ajouter des favoris", Toast.LENGTH_SHORT).show()
                return@launch
            }

            val propId = property?.id?.toIntOrNull() ?: return@launch

            try {
                val response = if (isFavorite) {
                    RetrofitClient.api.removeFavorite(sessionManager.bearerToken(token), propId)
                } else {
                    RetrofitClient.api.addFavorite(sessionManager.bearerToken(token), propId)
                }

                if (response.isSuccessful) {
                    isFavorite = !isFavorite
                    updateFavoriteIcon()
                    val msg = if (isFavorite) "Ajouté aux favoris" else "Retiré des favoris"
                    Toast.makeText(this@PropertyDetailActivity, msg, Toast.LENGTH_SHORT).show()
                } else {
                    Toast.makeText(this@PropertyDetailActivity, "Erreur serveur: ${response.code()}", Toast.LENGTH_SHORT).show()
                }
            } catch (e: Exception) {
                Toast.makeText(this@PropertyDetailActivity, "Erreur de connexion", Toast.LENGTH_SHORT).show()
            }
        }
    }

    private fun updateFavoriteIcon() {
        val icon = if (isFavorite) R.drawable.ic_favorite_filled else R.drawable.ic_favorite_border
        binding.buttonFavorite.setImageResource(icon)
    }
}

class ImagePagerAdapter(private val images: List<String>) : 
    RecyclerView.Adapter<ImagePagerAdapter.ViewHolder>() {

    class ViewHolder(val binding: ItemImagePagerBinding) : RecyclerView.ViewHolder(binding.root)

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): ViewHolder {
        val binding = ItemImagePagerBinding.inflate(
            LayoutInflater.from(parent.context), parent, false
        )
        return ViewHolder(binding)
    }

    override fun onBindViewHolder(holder: ViewHolder, position: Int) {
        Glide.with(holder.binding.imageViewPagerItem.context)
            .load(images[position])
            .placeholder(R.drawable.placeholder_property)
            .centerCrop()
            .into(holder.binding.imageViewPagerItem)
    }

    override fun getItemCount() = images.size
}
