package com.immopremium.app.model

import java.io.Serializable

data class Property(
    val id: String,
    val title: String,
    val description: String,
    val type: PropertyType,
    val transactionType: TransactionType,
    val price: Double,
    val surface: Double,
    val rooms: Int,
    val bedrooms: Int,
    val bathrooms: Int,
    val hasParking: Boolean,
    val hasGarden: Boolean,
    val hasPool: Boolean,
    val address: String,
    val city: String,
    val latitude: Double,
    val longitude: Double,
    val status: String,
    val isFeatured: Boolean,
    val views: Int,
    val coverImageUrl: String,
    val images: List<String>,
    val agentName: String,
    val agentPhone: String,
    val createdAt: String
) : Serializable {

    fun formattedPrice(): String {
        return String.format("%,.0f Ar", price)
    }

    fun typeIcon(): String {
        return when (type) {
            PropertyType.APARTMENT -> "🏢"
            PropertyType.HOUSE -> "🏠"
            PropertyType.VILLA -> "🏘️"
            PropertyType.LAND -> "🌳"
            PropertyType.COMMERCIAL -> "🏬"
        }
    }

    fun transactionLabel(): String {
        return when (transactionType) {
            TransactionType.SALE -> "À Vendre"
            TransactionType.RENT -> "À Louer"
        }
    }
}

enum class PropertyType {
    APARTMENT, HOUSE, VILLA, LAND, COMMERCIAL
}

enum class TransactionType {
    SALE, RENT
}
