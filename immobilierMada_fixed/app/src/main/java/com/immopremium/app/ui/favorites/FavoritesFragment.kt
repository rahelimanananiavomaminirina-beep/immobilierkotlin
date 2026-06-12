package com.immopremium.app.ui.favorites

import android.content.Intent
import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.Toast
import androidx.fragment.app.Fragment
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.LinearLayoutManager
import com.immopremium.app.adapter.PropertyAdapter
import com.immopremium.app.data.SessionManager
import com.immopremium.app.databinding.FragmentFavoritesBinding
import com.immopremium.app.model.Property
import com.immopremium.app.model.PropertyType
import com.immopremium.app.model.TransactionType
import com.immopremium.app.network.RetrofitClient
import com.immopremium.app.ui.properties.PropertyDetailActivity
import kotlinx.coroutines.launch

class FavoritesFragment : Fragment() {

    private var _binding: FragmentFavoritesBinding? = null
    private val binding get() = _binding!!
    private lateinit var sessionManager: SessionManager
    private lateinit var adapter: PropertyAdapter

    override fun onCreateView(inflater: LayoutInflater, container: ViewGroup?, savedInstanceState: Bundle?): View {
        _binding = FragmentFavoritesBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)
        sessionManager = SessionManager(requireContext())
        setupRecyclerView()
    }

    override fun onResume() {
        super.onResume()
        loadFavorites()
    }

    private fun setupRecyclerView() {
        adapter = PropertyAdapter { property ->
            startActivity(Intent(requireContext(), PropertyDetailActivity::class.java).apply {
                putExtra("PROPERTY_ID", property.id)
            })
        }
        binding.recyclerViewProperties.layoutManager = LinearLayoutManager(requireContext())
        binding.recyclerViewProperties.adapter = adapter
    }

    private fun loadFavorites() {
        viewLifecycleOwner.lifecycleScope.launch {
            val token = sessionManager.getToken()
            if (token.isNullOrEmpty()) {
                updateUi(emptyList(), true) // Affiche l'état vide si non connecté
                return@launch
            }

            try {
                val response = RetrofitClient.api.getFavorites(sessionManager.bearerToken(token))
                if (response.isSuccessful && response.body()?.success == true) {
                    val favorites = response.body()?.data?.favorites ?: emptyList()
                    val properties = favorites.map { fav ->
                        Property(
                            id              = fav.property.id.toString(),
                            title           = fav.property.title,
                            description     = "",
                            type            = when (fav.property.category) {
                                "appartement" -> PropertyType.APARTMENT
                                "terrain"     -> PropertyType.LAND
                                "bureau"      -> PropertyType.COMMERCIAL
                                else          -> PropertyType.HOUSE
                            },
                            transactionType = if (fav.property.type == "vente") TransactionType.SALE else TransactionType.RENT,
                            price           = fav.property.price,
                            surface         = fav.property.surface,
                            rooms = 0, bedrooms = 0, bathrooms = 0,
                            hasParking = false, hasGarden = false, hasPool = false,
                            address         = "",
                            city            = fav.property.city,
                            latitude        = 0.0,
                            longitude       = 0.0,
                            status          = if (fav.property.is_available) "Disponible" else "Indisponible",
                            isFeatured      = false,
                            views           = 0,
                            coverImageUrl   = fav.property.image ?: "",
                            images          = listOfNotNull(fav.property.image),
                            agentName       = "",
                            agentPhone      = "",
                            createdAt       = fav.created_at ?: ""
                        )
                    }
                    updateUi(properties, false)
                } else {
                    updateUi(emptyList(), true)
                }
            } catch (e: Exception) {
                updateUi(emptyList(), true)
                Toast.makeText(requireContext(), "Erreur de connexion aux favoris", Toast.LENGTH_SHORT).show()
            }
        }
    }

    private fun updateUi(properties: List<Property>, isError: Boolean) {
        adapter.submitList(properties)
        val isEmpty = properties.isEmpty()
        binding.layoutEmptyState.visibility = if (isEmpty) View.VISIBLE else View.GONE
        binding.recyclerViewProperties.visibility = if (isEmpty) View.GONE else View.VISIBLE
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
