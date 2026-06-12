package com.immopremium.app.adapter

import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.recyclerview.widget.DiffUtil
import androidx.recyclerview.widget.ListAdapter
import androidx.recyclerview.widget.RecyclerView
import com.bumptech.glide.Glide
import com.immopremium.app.databinding.ItemPropertyBinding
import com.immopremium.app.model.Property
import com.immopremium.app.model.TransactionType
import com.immopremium.app.R

class PropertyAdapter(private val onItemClick: (Property) -> Unit) :
    ListAdapter<Property, PropertyAdapter.PropertyViewHolder>(PropertyDiffCallback()) {

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): PropertyViewHolder {
        val binding = ItemPropertyBinding.inflate(
            LayoutInflater.from(parent.context),
            parent,
            false
        )
        return PropertyViewHolder(binding)
    }

    override fun onBindViewHolder(holder: PropertyViewHolder, position: Int) {
        holder.bind(getItem(position))
    }

    inner class PropertyViewHolder(private val binding: ItemPropertyBinding) :
        RecyclerView.ViewHolder(binding.root) {

        fun bind(property: Property) {
            binding.apply {
                textViewTitle.text = property.title
                textViewPrice.text = property.formattedPrice()
                textViewAddress.text = "${property.city}, ${property.address}"
                textViewSurface.text = "${property.surface} m²"
                textViewRooms.text = "${property.rooms} p."

                // Badge Featured
                textViewFeaturedBadge.visibility = if (property.isFeatured) View.VISIBLE else View.GONE

                // Badge Transaction
                textViewTransactionBadge.text = property.transactionLabel()
                val badgeDrawable = if (property.transactionType == TransactionType.SALE) {
                    R.drawable.badge_sale
                } else {
                    R.drawable.badge_rent
                }
                textViewTransactionBadge.setBackgroundResource(badgeDrawable)

                // Image
                Glide.with(imageViewProperty.context)
                    .load(property.coverImageUrl)
                    .centerCrop()
                    .placeholder(R.drawable.placeholder_property)
                    .into(imageViewProperty)

                root.setOnClickListener { onItemClick(property) }
            }
        }
    }

    class PropertyDiffCallback : DiffUtil.ItemCallback<Property>() {
        override fun areItemsTheSame(oldItem: Property, newItem: Property): Boolean {
            return oldItem.id == newItem.id
        }

        override fun areContentsTheSame(oldItem: Property, newItem: Property): Boolean {
            return oldItem == newItem
        }
    }
}
