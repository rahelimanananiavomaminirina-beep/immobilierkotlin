package com.immopremium.app.data

import com.immopremium.app.model.Property
import com.immopremium.app.model.PropertyType
import com.immopremium.app.model.TransactionType

// Images par catégorie (identique à ImageSeeder.php Laravel)
private val IMG_MAISON = listOf(
    "https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80",
    "https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80",
    "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80"
)
private val IMG_APPARTEMENT = listOf(
    "https://images.unsplash.com/photo-1485547155770-c020fd3befe4?auto=format&fit=crop&w=800&q=80",
    "https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80",
    "https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80"
)
private val IMG_TERRAIN = listOf(
    "https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=800&q=80",
    "https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=800&q=80",
    "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=80"
)
private val IMG_BUREAU = listOf(
    "https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80",
    "https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=800&q=80",
    "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80"
)

// Agents (UserSeeder.php)
private const val AGENT_JP_NAME   = "Jean-Pierre"
private const val AGENT_JP_PHONE  = "+261 34 12 345 67"
private const val AGENT_MC_NAME   = "Marie-Claire"
private const val AGENT_MC_PHONE  = "+261 34 98 765 43"
private const val AGENT_ANT_NAME  = "Antony"
private const val AGENT_ANT_PHONE = "+261 33 11 223 34"

object MockData {

    val properties = listOf(

        // 1 — Villa moderne avec piscine à Ivandry
        Property(
            id = "1",
            title = "Villa moderne avec piscine à Ivandry",
            description = "Magnifique villa de 5 pièces avec piscine et jardin paysager. Vue panoramique sur la capitale.",
            type = PropertyType.VILLA,
            transactionType = TransactionType.SALE,
            price = 350_000_000.0,
            surface = 320.0,
            rooms = 5,
            bedrooms = 4,
            bathrooms = 2,
            hasParking = true,
            hasGarden = true,
            hasPool = true,
            address = "Lot III-B Ivandry",
            city = "Antananarivo",
            latitude = -18.8792,
            longitude = 47.5479,
            status = "Disponible",
            isFeatured = true,
            views = 1250,
            coverImageUrl = IMG_MAISON[0],
            images = IMG_MAISON,
            agentName = AGENT_JP_NAME,
            agentPhone = AGENT_JP_PHONE,
            createdAt = "2024-01-01"
        ),

        // 2 — Appartement F3 centre-ville Analakely
        Property(
            id = "2",
            title = "Appartement F3 centre-ville Analakely",
            description = "Bel appartement au cœur de la ville, proche de toutes commodités. Cuisine équipée, parquet en bois.",
            type = PropertyType.APARTMENT,
            transactionType = TransactionType.RENT,
            price = 1_200_000.0,
            surface = 85.0,
            rooms = 3,
            bedrooms = 2,
            bathrooms = 1,
            hasParking = false,
            hasGarden = false,
            hasPool = false,
            address = "Rue Rainitovo Analakely",
            city = "Antananarivo",
            latitude = -18.9099,
            longitude = 47.5362,
            status = "Disponible",
            isFeatured = false,
            views = 850,
            coverImageUrl = IMG_APPARTEMENT[0],
            images = IMG_APPARTEMENT,
            agentName = AGENT_MC_NAME,
            agentPhone = AGENT_MC_PHONE,
            createdAt = "2024-01-01"
        ),

        // 3 — Maison familiale à Ambatobe
        Property(
            id = "3",
            title = "Maison familiale à Ambatobe",
            description = "Grande maison familiale sur terrain de 1000 m². Quartier résidentiel calme et sécurisé.",
            type = PropertyType.HOUSE,
            transactionType = TransactionType.SALE,
            price = 180_000_000.0,
            surface = 210.0,
            rooms = 6,
            bedrooms = 4,
            bathrooms = 2,
            hasParking = true,
            hasGarden = true,
            hasPool = false,
            address = "Ambatobe Hauteur",
            city = "Antananarivo",
            latitude = -18.8650,
            longitude = 47.5320,
            status = "Disponible",
            isFeatured = false,
            views = 620,
            coverImageUrl = IMG_MAISON[0],
            images = IMG_MAISON,
            agentName = AGENT_ANT_NAME,
            agentPhone = AGENT_ANT_PHONE,
            createdAt = "2024-01-01"
        ),

        // 4 — Studio meublé à Tsiadana
        Property(
            id = "4",
            title = "Studio meublé à Tsiadana",
            description = "Studio entièrement meublé, idéal pour étudiant ou jeune professionnel. Proche université.",
            type = PropertyType.APARTMENT,
            transactionType = TransactionType.RENT,
            price = 450_000.0,
            surface = 35.0,
            rooms = 1,
            bedrooms = 1,
            bathrooms = 1,
            hasParking = false,
            hasGarden = false,
            hasPool = false,
            address = "Tsiadana Campus",
            city = "Antananarivo",
            latitude = -18.9180,
            longitude = 47.5280,
            status = "Disponible",
            isFeatured = false,
            views = 430,
            coverImageUrl = IMG_APPARTEMENT[0],
            images = IMG_APPARTEMENT,
            agentName = AGENT_JP_NAME,
            agentPhone = AGENT_JP_PHONE,
            createdAt = "2024-01-01"
        ),

        // 5 — Terrain constructible à Talatamaty
        Property(
            id = "5",
            title = "Terrain constructible à Talatamaty",
            description = "Terrain plat de 500 m² en zone résidentielle. Viabilisé, accès bitumé.",
            type = PropertyType.LAND,
            transactionType = TransactionType.SALE,
            price = 45_000_000.0,
            surface = 500.0,
            rooms = 0,
            bedrooms = 0,
            bathrooms = 0,
            hasParking = false,
            hasGarden = false,
            hasPool = false,
            address = "Talatamaty Route principale",
            city = "Antananarivo",
            latitude = -18.8420,
            longitude = 47.4820,
            status = "Disponible",
            isFeatured = false,
            views = 290,
            coverImageUrl = IMG_TERRAIN[0],
            images = IMG_TERRAIN,
            agentName = AGENT_MC_NAME,
            agentPhone = AGENT_MC_PHONE,
            createdAt = "2024-01-01"
        ),

        // 6 — Villa à Ambohimangakely
        Property(
            id = "6",
            title = "Villa à Ambohimangakely",
            description = "Villa contemporaine avec belle vue. 4 chambres, grande salle de séjour, terrasse.",
            type = PropertyType.VILLA,
            transactionType = TransactionType.SALE,
            price = 260_000_000.0,
            surface = 240.0,
            rooms = 6,
            bedrooms = 4,
            bathrooms = 2,
            hasParking = true,
            hasGarden = true,
            hasPool = false,
            address = "Ambohimangakely centre",
            city = "Antananarivo",
            latitude = -18.9120,
            longitude = 47.5820,
            status = "Disponible",
            isFeatured = true,
            views = 980,
            coverImageUrl = IMG_MAISON[2],
            images = IMG_MAISON,
            agentName = AGENT_ANT_NAME,
            agentPhone = AGENT_ANT_PHONE,
            createdAt = "2024-01-01"
        ),

        // 7 — Local commercial Behoririka
        Property(
            id = "7",
            title = "Local commercial Behoririka",
            description = "Local commercial de 120 m² en rez-de-chaussée, grande vitrine, forte affluence piétonne.",
            type = PropertyType.COMMERCIAL,
            transactionType = TransactionType.RENT,
            price = 3_500_000.0,
            surface = 120.0,
            rooms = 2,
            bedrooms = 0,
            bathrooms = 1,
            hasParking = false,
            hasGarden = false,
            hasPool = false,
            address = "Rue Behoririka",
            city = "Antananarivo",
            latitude = -18.9050,
            longitude = 47.5300,
            status = "Disponible",
            isFeatured = false,
            views = 540,
            coverImageUrl = IMG_BUREAU[0],
            images = IMG_BUREAU,
            agentName = AGENT_JP_NAME,
            agentPhone = AGENT_JP_PHONE,
            createdAt = "2024-01-01"
        ),

        // 8 — Appartement F4 à Faravohitra
        Property(
            id = "8",
            title = "Appartement F4 à Faravohitra",
            description = "Spacieux appartement vue haute-ville. Séjour double, cuisine américaine, balcon panoramique.",
            type = PropertyType.APARTMENT,
            transactionType = TransactionType.SALE,
            price = 120_000_000.0,
            surface = 130.0,
            rooms = 4,
            bedrooms = 3,
            bathrooms = 2,
            hasParking = true,
            hasGarden = false,
            hasPool = false,
            address = "Faravohitra Hauteurs",
            city = "Antananarivo",
            latitude = -18.8980,
            longitude = 47.5380,
            status = "Disponible",
            isFeatured = false,
            views = 710,
            coverImageUrl = IMG_APPARTEMENT[0],
            images = IMG_APPARTEMENT,
            agentName = AGENT_MC_NAME,
            agentPhone = AGENT_MC_PHONE,
            createdAt = "2024-01-01"
        ),

        // 9 — Maison à louer Ambohipo
        Property(
            id = "9",
            title = "Maison à louer Ambohipo",
            description = "Maison de 3 chambres avec jardin, garage double. Quartier calme proche lycée français.",
            type = PropertyType.HOUSE,
            transactionType = TransactionType.RENT,
            price = 2_200_000.0,
            surface = 160.0,
            rooms = 5,
            bedrooms = 3,
            bathrooms = 2,
            hasParking = true,
            hasGarden = true,
            hasPool = false,
            address = "Ambohipo Quartier résidentiel",
            city = "Antananarivo",
            latitude = -18.8890,
            longitude = 47.5550,
            status = "Disponible",
            isFeatured = false,
            views = 480,
            coverImageUrl = IMG_MAISON[0],
            images = IMG_MAISON,
            agentName = AGENT_ANT_NAME,
            agentPhone = AGENT_ANT_PHONE,
            createdAt = "2024-01-01"
        ),

        // 10 — Terrain à bâtir Ambohijanaka
        Property(
            id = "10",
            title = "Terrain à bâtir Ambohijanaka",
            description = "Terrain de 800 m² plat et viabilisé. Zone calme, titre foncier disponible.",
            type = PropertyType.LAND,
            transactionType = TransactionType.SALE,
            price = 60_000_000.0,
            surface = 800.0,
            rooms = 0,
            bedrooms = 0,
            bathrooms = 0,
            hasParking = false,
            hasGarden = false,
            hasPool = false,
            address = "Ambohijanaka",
            city = "Antananarivo",
            latitude = -18.8750,
            longitude = 47.5100,
            status = "Disponible",
            isFeatured = false,
            views = 320,
            coverImageUrl = IMG_TERRAIN[0],
            images = IMG_TERRAIN,
            agentName = AGENT_JP_NAME,
            agentPhone = AGENT_JP_PHONE,
            createdAt = "2024-01-01"
        ),

        // 11 — Villa luxe panoramique Ankadivato
        Property(
            id = "11",
            title = "Villa luxe panoramique Ankadivato",
            description = "Résidence de prestige. Piscine à débordement, home cinéma, domotique, sécurité biométrique.",
            type = PropertyType.VILLA,
            transactionType = TransactionType.SALE,
            price = 650_000_000.0,
            surface = 480.0,
            rooms = 10,
            bedrooms = 6,
            bathrooms = 4,
            hasParking = true,
            hasGarden = true,
            hasPool = true,
            address = "Ankadivato Résidence Prestige",
            city = "Antananarivo",
            latitude = -18.8810,
            longitude = 47.5450,
            status = "Disponible",
            isFeatured = true,
            views = 1800,
            coverImageUrl = IMG_MAISON[2],
            images = IMG_MAISON,
            agentName = AGENT_MC_NAME,
            agentPhone = AGENT_MC_PHONE,
            createdAt = "2024-01-01"
        ),

        // 12 — F2 neuf Ankadimbahoaka
        Property(
            id = "12",
            title = "F2 neuf Ankadimbahoaka",
            description = "Appartement neuf dans résidence fermée, piscine commune, gardien, interphone.",
            type = PropertyType.APARTMENT,
            transactionType = TransactionType.SALE,
            price = 75_000_000.0,
            surface = 68.0,
            rooms = 2,
            bedrooms = 1,
            bathrooms = 1,
            hasParking = true,
            hasGarden = false,
            hasPool = true,
            address = "Ankadimbahoaka Résidence Verte",
            city = "Antananarivo",
            latitude = -18.9350,
            longitude = 47.5180,
            status = "Disponible",
            isFeatured = false,
            views = 560,
            coverImageUrl = IMG_APPARTEMENT[0],
            images = IMG_APPARTEMENT,
            agentName = AGENT_ANT_NAME,
            agentPhone = AGENT_ANT_PHONE,
            createdAt = "2024-01-01"
        ),

        // 13 — Bureau open-space Ankorondrano
        Property(
            id = "13",
            title = "Bureau open-space Ankorondrano",
            description = "Plateau de bureaux 200 m², climatisé, fibre optique, parking entreprise.",
            type = PropertyType.COMMERCIAL,
            transactionType = TransactionType.RENT,
            price = 8_000_000.0,
            surface = 200.0,
            rooms = 4,
            bedrooms = 0,
            bathrooms = 2,
            hasParking = true,
            hasGarden = false,
            hasPool = false,
            address = "Ankorondrano Business District",
            city = "Antananarivo",
            latitude = -18.8920,
            longitude = 47.5250,
            status = "Disponible",
            isFeatured = false,
            views = 690,
            coverImageUrl = IMG_BUREAU[0],
            images = IMG_BUREAU,
            agentName = AGENT_JP_NAME,
            agentPhone = AGENT_JP_PHONE,
            createdAt = "2024-01-01"
        ),

        // 14 — Maison traditionnelle Ambohitrarahaba
        Property(
            id = "14",
            title = "Maison traditionnelle Ambohitrarahaba",
            description = "Charmante maison malgache rénovée, murs en pierre, tuiles anciennes, jardin arboré 600 m².",
            type = PropertyType.HOUSE,
            transactionType = TransactionType.SALE,
            price = 95_000_000.0,
            surface = 150.0,
            rooms = 5,
            bedrooms = 3,
            bathrooms = 1,
            hasParking = false,
            hasGarden = true,
            hasPool = false,
            address = "Ambohitrarahaba",
            city = "Antananarivo",
            latitude = -18.8690,
            longitude = 47.5600,
            status = "Disponible",
            isFeatured = false,
            views = 410,
            coverImageUrl = IMG_MAISON[0],
            images = IMG_MAISON,
            agentName = AGENT_MC_NAME,
            agentPhone = AGENT_MC_PHONE,
            createdAt = "2024-01-01"
        ),

        // 15 — Appartement meublé Antsahavola
        Property(
            id = "15",
            title = "Appartement meublé Antsahavola",
            description = "Appartement haut standing entièrement meublé. Idéal expatriés et missions professionnelles.",
            type = PropertyType.APARTMENT,
            transactionType = TransactionType.RENT,
            price = 3_800_000.0,
            surface = 110.0,
            rooms = 3,
            bedrooms = 2,
            bathrooms = 1,
            hasParking = true,
            hasGarden = false,
            hasPool = false,
            address = "Antsahavola Hauteurs",
            city = "Antananarivo",
            latitude = -18.9060,
            longitude = 47.5340,
            status = "Disponible",
            isFeatured = false,
            views = 770,
            coverImageUrl = IMG_APPARTEMENT[0],
            images = IMG_APPARTEMENT,
            agentName = AGENT_ANT_NAME,
            agentPhone = AGENT_ANT_PHONE,
            createdAt = "2024-01-01"
        ),

        // 16 — Villa de caractère Soarano
        Property(
            id = "16",
            title = "Villa de caractère Soarano",
            description = "Villa idéale profession libérale ou habitation. Grand espace de réception, proche centre-ville.",
            type = PropertyType.VILLA,
            transactionType = TransactionType.SALE,
            price = 195_000_000.0,
            surface = 280.0,
            rooms = 7,
            bedrooms = 4,
            bathrooms = 3,
            hasParking = true,
            hasGarden = true,
            hasPool = false,
            address = "Soarano Centre",
            city = "Antananarivo",
            latitude = -18.9140,
            longitude = 47.5310,
            status = "Disponible",
            isFeatured = false,
            views = 530,
            coverImageUrl = IMG_MAISON[2],
            images = IMG_MAISON,
            agentName = AGENT_JP_NAME,
            agentPhone = AGENT_JP_PHONE,
            createdAt = "2024-01-01"
        ),

        // 17 — Studio économique Isotry
        Property(
            id = "17",
            title = "Studio économique Isotry",
            description = "Studio bien situé proche du marché central et transports. Eau et électricité inclus.",
            type = PropertyType.APARTMENT,
            transactionType = TransactionType.RENT,
            price = 300_000.0,
            surface = 28.0,
            rooms = 1,
            bedrooms = 1,
            bathrooms = 1,
            hasParking = false,
            hasGarden = false,
            hasPool = false,
            address = "Isotry Marché",
            city = "Antananarivo",
            latitude = -18.9210,
            longitude = 47.5240,
            status = "Disponible",
            isFeatured = false,
            views = 350,
            coverImageUrl = IMG_APPARTEMENT[0],
            images = IMG_APPARTEMENT,
            agentName = AGENT_MC_NAME,
            agentPhone = AGENT_MC_PHONE,
            createdAt = "2024-01-01"
        ),

        // 18 — Grand terrain Ambohidratrimo
        Property(
            id = "18",
            title = "Grand terrain Ambohidratrimo",
            description = "Terrain constructible de 1500 m², légèrement en pente, beau panorama. Zone résidentielle.",
            type = PropertyType.LAND,
            transactionType = TransactionType.SALE,
            price = 40_000_000.0,
            surface = 1500.0,
            rooms = 0,
            bedrooms = 0,
            bathrooms = 0,
            hasParking = false,
            hasGarden = false,
            hasPool = false,
            address = "Ambohidratrimo",
            city = "Antananarivo",
            latitude = -18.7730,
            longitude = 47.4690,
            status = "Disponible",
            isFeatured = false,
            views = 260,
            coverImageUrl = IMG_TERRAIN[0],
            images = IMG_TERRAIN,
            agentName = AGENT_ANT_NAME,
            agentPhone = AGENT_ANT_PHONE,
            createdAt = "2024-01-01"
        ),

        // 19 — Maison F5 Bel Air
        Property(
            id = "19",
            title = "Maison F5 Bel Air",
            description = "Grande maison familiale dans le quartier Bel Air, jardin, garage, très bon état général.",
            type = PropertyType.HOUSE,
            transactionType = TransactionType.SALE,
            price = 145_000_000.0,
            surface = 190.0,
            rooms = 5,
            bedrooms = 3,
            bathrooms = 2,
            hasParking = true,
            hasGarden = true,
            hasPool = false,
            address = "Bel Air Antananarivo",
            city = "Antananarivo",
            latitude = -18.8950,
            longitude = 47.5410,
            status = "Disponible",
            isFeatured = false,
            views = 490,
            coverImageUrl = IMG_MAISON[0],
            images = IMG_MAISON,
            agentName = AGENT_JP_NAME,
            agentPhone = AGENT_JP_PHONE,
            createdAt = "2024-01-01"
        ),

        // 20 — Appartement F2 Mahamasina
        Property(
            id = "20",
            title = "Appartement F2 Mahamasina",
            description = "Appartement bien entretenu face au stade. Séjour lumineux, cuisine séparée, immeuble sécurisé.",
            type = PropertyType.APARTMENT,
            transactionType = TransactionType.RENT,
            price = 900_000.0,
            surface = 60.0,
            rooms = 2,
            bedrooms = 1,
            bathrooms = 1,
            hasParking = false,
            hasGarden = false,
            hasPool = false,
            address = "Mahamasina Stade",
            city = "Antananarivo",
            latitude = -18.9200,
            longitude = 47.5360,
            status = "Disponible",
            isFeatured = false,
            views = 440,
            coverImageUrl = IMG_APPARTEMENT[0],
            images = IMG_APPARTEMENT,
            agentName = AGENT_MC_NAME,
            agentPhone = AGENT_MC_PHONE,
            createdAt = "2024-01-01"
        )
    )

    fun filterByType(type: PropertyType): List<Property> =
        properties.filter { it.type == type }

    fun filterByTransaction(type: TransactionType): List<Property> =
        properties.filter { it.transactionType == type }

    fun featured(): List<Property> =
        properties.filter { it.isFeatured }

    fun getById(id: String): Property? =
        properties.find { it.id == id }

    fun search(query: String): List<Property> =
        properties.filter {
            it.title.contains(query, ignoreCase = true)   ||
                    it.city.contains(query, ignoreCase = true)    ||
                    it.address.contains(query, ignoreCase = true)
        }
}