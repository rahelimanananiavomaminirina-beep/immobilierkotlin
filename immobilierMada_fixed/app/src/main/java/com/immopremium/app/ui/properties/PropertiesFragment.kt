package com.immopremium.app.ui.properties

import android.content.Intent
import android.os.Bundle
import android.view.LayoutInflater
import android.view. View
import android.view.ViewGroup
import androidx.core.widget.addTextChangedListener
import androidx.fragment.app.Fragment
import androidx.lifecycle.lifecycleScope
import androidx.recyclerview.widget.LinearLayoutManager
import com.google.android.material.chip.Chip
import com.immopremium.app.adapter.PropertyAdapter
import com.immopremium.app.data.toProperty
import com.immopremium.app.databinding.FragmentPropertiesBinding
import com.immopremium.app.model.Property
import com.immopremium.app.network.RetrofitClient
import kotlinx.coroutines.Job
import kotlinx.coroutines.delay
import kotlinx.coroutines.launch

class PropertiesFragment : Fragment() {

    private var _binding: FragmentPropertiesBinding? = null
    private val binding get() = _binding!!
    private lateinit var propertyAdapter: PropertyAdapter

    private var allProperties: List<Property> = emptyList()
    private var activeType: String? = null
    private var activeCategory: String? = null
    private var searchJob: Job? = null

    override fun onCreateView(inflater: LayoutInflater, container: ViewGroup?, savedInstanceState: Bundle?): View {
        _binding = FragmentPropertiesBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)
        setupRecyclerView()
        setupFilters()
        setupSearch()
        loadProperties()
    }

    private fun setupRecyclerView() {
        propertyAdapter = PropertyAdapter { property ->
            val intent = Intent(requireContext(), PropertyDetailActivity::class.java).apply {
                putExtra("PROPERTY_ID", property.id)
            }
            startActivity(intent)
        }
        binding.recyclerViewProperties.apply {
            layoutManager = LinearLayoutManager(requireContext())
            adapter = propertyAdapter
        }
    }

    private fun loadProperties(type: String? = null, category: String? = null) {
        viewLifecycleOwner.lifecycleScope.launch {
            try {
                val response = RetrofitClient.api.getProperties(
                    type = type,
                    category = category,
                    perPage = 50
                )
                if (response.isSuccessful && response.body()?.success == true) {
                    val list = response.body()!!.data!!.properties.map { it.toProperty() }
                    allProperties = list
                    updateList(list)
                }
            } catch (e: Exception) {
                // Fallback sur MockData si pas de réseau
                allProperties = com.immopremium.app.data.MockData.properties
                updateList(allProperties)
            }
        }
    }

    private fun setupFilters() {
        binding.chipGroupFilters.setOnCheckedStateChangeListener { group, checkedIds ->
            if (checkedIds.isEmpty()) {
                activeType = null; activeCategory = null
                loadProperties()
                return@setOnCheckedStateChangeListener
            }
            val chip = group.findViewById<Chip>(checkedIds.first())
            when (chip?.text?.toString()) {
                "Vente"     -> { activeType = "vente";    activeCategory = null }
                "Location"  -> { activeType = "location"; activeCategory = null }
                "Villas"    -> { activeType = null; activeCategory = "maison" }
                "Apparts"   -> { activeType = null; activeCategory = "appartement" }
                "Maisons"   -> { activeType = null; activeCategory = "maison" }
                "Terrains"  -> { activeType = null; activeCategory = "terrain" }
                else        -> { activeType = null; activeCategory = null }
            }
            loadProperties(activeType, activeCategory)
        }
    }

    private fun setupSearch() {
        binding.editTextSearch.addTextChangedListener { text ->
            searchJob?.cancel()
            val query = text.toString()
            if (query.isEmpty()) {
                updateList(allProperties)
            } else {
                searchJob = viewLifecycleOwner.lifecycleScope.launch {
                    delay(300) // debounce
                    val filtered = allProperties.filter {
                        it.title.contains(query, ignoreCase = true) ||
                                it.city.contains(query, ignoreCase = true)
                    }
                    updateList(filtered)
                }
            }
        }
    }

    private fun updateList(list: List<Property>) {
        propertyAdapter.submitList(list)
        binding.textViewResultCount.text = "${list.size} biens trouvés"
        binding.layoutEmptyState.visibility = if (list.isEmpty()) View.VISIBLE else View.GONE
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
