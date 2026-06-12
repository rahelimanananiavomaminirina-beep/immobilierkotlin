package com.immopremium.app.ui.map

import android.content.Intent
import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.fragment.app.Fragment
import androidx.lifecycle.lifecycleScope
import com.bumptech.glide.Glide
import com.google.android.gms.maps.CameraUpdateFactory
import com.google.android.gms.maps.GoogleMap
import com.google.android.gms.maps.OnMapReadyCallback
import com.google.android.gms.maps.SupportMapFragment
import com.google.android.gms.maps.model.BitmapDescriptorFactory
import com.google.android.gms.maps.model.LatLng
import com.google.android.gms.maps.model.MarkerOptions
import com.google.android.material.bottomsheet.BottomSheetBehavior
import com.google.android.material.chip.Chip
import com.immopremium.app.R
import com.immopremium.app.data.MockData
import com.immopremium.app.data.toProperty
import com.immopremium.app.databinding.FragmentMapBinding
import com.immopremium.app.databinding.LayoutMapPreviewSheetBinding
import com.immopremium.app.model.Property
import com.immopremium.app.model.TransactionType
import com.immopremium.app.network.RetrofitClient
import com.immopremium.app.ui.properties.PropertyDetailActivity
import kotlinx.coroutines.launch

class MapFragment : Fragment(), OnMapReadyCallback {

    private var _binding: FragmentMapBinding? = null
    private val binding get() = _binding!!
    private var googleMap: GoogleMap? = null
    private lateinit var bottomSheetBehavior: BottomSheetBehavior<View>
    private lateinit var sheetBinding: LayoutMapPreviewSheetBinding

    override fun onCreateView(
        inflater: LayoutInflater,
        container: ViewGroup?,
        savedInstanceState: Bundle?
    ): View {
        _binding = FragmentMapBinding.inflate(inflater, container, false)
        sheetBinding = LayoutMapPreviewSheetBinding.bind(binding.bottomSheetProperty.root)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)

        val mapFragment = childFragmentManager
            .findFragmentById(R.id.map) as SupportMapFragment
        mapFragment.getMapAsync(this)

        setupBottomSheet()
        setupFilters()
    }

    private fun setupBottomSheet() {
        bottomSheetBehavior = BottomSheetBehavior.from(binding.bottomSheetProperty.root)
        bottomSheetBehavior.state = BottomSheetBehavior.STATE_HIDDEN
    }

    private fun setupFilters() {
        binding.chipGroupMapFilters.setOnCheckedStateChangeListener { group, checkedIds ->
            val filter = if (checkedIds.isEmpty()) {
                "Tous"
            } else {
                val chip = group.findViewById<Chip>(checkedIds.first())
                chip?.text?.toString() ?: "Tous"
            }
            refreshMarkers(filter)
        }
    }

    override fun onMapReady(map: GoogleMap) {
        googleMap = map
        val tana = LatLng(-18.9099, 47.5362)
        googleMap?.moveCamera(CameraUpdateFactory.newLatLngZoom(tana, 13f))

        googleMap?.setOnMapClickListener {
            bottomSheetBehavior.state = BottomSheetBehavior.STATE_HIDDEN
        }

        googleMap?.setOnMarkerClickListener { marker ->
            val property = marker.tag as? Property
            property?.let { showPropertyPreview(it) }
            true // true = on consomme l'event, pas de popup titre par défaut
        }

        refreshMarkers("Tous")
    }

    private fun refreshMarkers(filter: String) {
        googleMap?.clear()
        viewLifecycleOwner.lifecycleScope.launch {
            val list = try {
                val type = when (filter) {
                    "Vente"    -> "vente"
                    "Location" -> "location"
                    else       -> null
                }
                val response = RetrofitClient.api.getProperties(type = type, perPage = 50)
                if (response.isSuccessful && response.body()?.success == true) {
                    response.body()!!.data!!.properties.map { it.toProperty() }
                } else {
                    MockData.properties
                }
            } catch (e: Exception) {
                MockData.properties
            }

            list.forEach { property ->
                val latLng = LatLng(property.latitude, property.longitude)
                val hue = if (property.transactionType == TransactionType.SALE)
                    BitmapDescriptorFactory.HUE_RED else BitmapDescriptorFactory.HUE_AZURE
                val marker = googleMap?.addMarker(
                    MarkerOptions().position(latLng).title(property.title)
                        .icon(BitmapDescriptorFactory.defaultMarker(hue))
                )
                marker?.tag = property
            }
        }
    }

    private fun showPropertyPreview(property: Property) {
        sheetBinding.textViewSheetTitle.text = property.title
        sheetBinding.textViewSheetPrice.text = property.formattedPrice()
        sheetBinding.textViewSheetType.text =
            "${property.typeIcon()} ${property.transactionLabel()}"

        Glide.with(requireContext())
            .load(property.coverImageUrl)
            .centerCrop()
            .into(sheetBinding.imageViewSheet)

        sheetBinding.root.setOnClickListener {
            val intent = Intent(requireContext(), PropertyDetailActivity::class.java).apply {
                putExtra("PROPERTY_ID", property.id)
            }
            startActivity(intent)
        }

        bottomSheetBehavior.state = BottomSheetBehavior.STATE_EXPANDED
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
