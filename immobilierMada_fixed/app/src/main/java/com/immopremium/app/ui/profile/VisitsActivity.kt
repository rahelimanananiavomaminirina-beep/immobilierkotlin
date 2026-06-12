package com.immopremium.app.ui.profile

import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.LinearLayoutManager
import androidx.recyclerview.widget.RecyclerView
import com.immopremium.app.data.SessionManager
import com.immopremium.app.databinding.ActivityVisitsBinding
import com.immopremium.app.databinding.ItemVisitBinding
import com.immopremium.app.network.RetrofitClient
import com.immopremium.app.network.VisitApi
import kotlinx.coroutines.launch

class VisitsActivity : AppCompatActivity() {

    private lateinit var binding: ActivityVisitsBinding
    private lateinit var sessionManager: SessionManager
    private lateinit var visitsAdapter: VisitsAdapter

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityVisitsBinding.inflate(layoutInflater)
        setContentView(binding.root)

        sessionManager = SessionManager(this)
        setupToolbar()
        setupRecyclerView()
        loadVisits()
    }

    private fun setupToolbar() {
        setSupportActionBar(binding.toolbar)
        supportActionBar?.setDisplayHomeAsUpEnabled(true)
        binding.toolbar.setNavigationOnClickListener { finish() }
    }

    private fun setupRecyclerView() {
        visitsAdapter = VisitsAdapter()
        binding.recyclerViewVisits.apply {
            layoutManager = LinearLayoutManager(this@VisitsActivity)
            adapter = visitsAdapter
        }
    }

    private fun loadVisits() {
        lifecycleScope.launch {
            binding.progressBar.visibility = View.VISIBLE
            val token = sessionManager.getToken()
            if (token.isNullOrEmpty()) {
                binding.progressBar.visibility = View.GONE
                binding.layoutEmptyState.visibility = View.VISIBLE
                return@launch
            }

            try {
                val response = RetrofitClient.api.getVisits(sessionManager.bearerToken(token))
                binding.progressBar.visibility = View.GONE
                if (response.isSuccessful && response.body()?.success == true) {
                    val visits = response.body()?.data?.visits ?: emptyList()
                    visitsAdapter.submitList(visits)
                    binding.layoutEmptyState.visibility = if (visits.isEmpty()) View.VISIBLE else View.GONE
                } else {
                    Toast.makeText(this@VisitsActivity, "Erreur serveur", Toast.LENGTH_SHORT).show()
                }
            } catch (e: Exception) {
                binding.progressBar.visibility = View.GONE
                Toast.makeText(this@VisitsActivity, "Erreur réseau", Toast.LENGTH_SHORT).show()
            }
        }
    }
}

class VisitsAdapter : RecyclerView.Adapter<VisitsAdapter.ViewHolder>() {

    private var visits: List<VisitApi> = emptyList()

    fun submitList(newList: List<VisitApi>) {
        visits = newList
        notifyDataSetChanged()
    }

    class ViewHolder(val binding: ItemVisitBinding) : RecyclerView.ViewHolder(binding.root)

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): ViewHolder {
        val binding = ItemVisitBinding.inflate(LayoutInflater.from(parent.context), parent, false)
        return ViewHolder(binding)
    }

    override fun onBindViewHolder(holder: ViewHolder, position: Int) {
        val visit = visits[position]
        holder.binding.apply {
            textViewVisitTitle.text = visit.property.title
            textViewVisitAddress.text = "${visit.property.city}, ${visit.property.address}"
            textViewVisitDate.text = visit.date
            textViewVisitStatus.text = visit.status
            textViewVisitMessage.text = visit.message ?: "Pas de message"
            
            // Couleur du statut (simplifié)
            textViewVisitStatus.alpha = if (visit.status == "confirmée") 1.0f else 0.5f
        }
    }

    override fun getItemCount() = visits.size
}
