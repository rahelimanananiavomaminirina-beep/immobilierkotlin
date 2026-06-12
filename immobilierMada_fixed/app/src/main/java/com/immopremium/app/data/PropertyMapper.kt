package com.immopremium.app.data

import com.immopremium.app.model.Property
import com.immopremium.app.model.PropertyType
import com.immopremium.app.model.TransactionType
import com.immopremium.app.network.PropertyApi

// Convertit un PropertyApi (réseau) en Property (modèle Android existant)
// Aucune modification du modèle Property.kt nécessaire
fun PropertyApi.toProperty(): Property {
    val coverUrl = images.firstOrNull { it.is_primary }?.url
        ?: images.firstOrNull()?.url
        ?: ""

    return Property(
        id            = id.toString(),
        title         = title,
        description   = description ?: "",
        type          = when (category) {
            "appartement" -> PropertyType.APARTMENT
            "terrain"     -> PropertyType.LAND
            "bureau"      -> PropertyType.COMMERCIAL
            else          -> PropertyType.HOUSE   // "maison" + tout le reste
        },
        transactionType = if (type == "vente") TransactionType.SALE else TransactionType.RENT,
        price         = price,
        surface       = surface,
        rooms         = 0,      // non retourné par l'API index (disponible dans show)
        bedrooms      = 0,
        bathrooms     = 0,
        hasParking    = false,
        hasGarden     = false,
        hasPool       = false,
        address       = address,
        city          = city,
        latitude      = latitude ?: 0.0,
        longitude     = longitude ?: 0.0,
        status        = if (is_available) "Disponible" else "Indisponible",
        isFeatured    = false,
        views         = 0,
        coverImageUrl = coverUrl,
        images        = images.map { it.url },
        agentName     = agent?.name ?: "",
        agentPhone    = agent?.phone ?: "",
        createdAt     = created_at ?: ""
    )
}
