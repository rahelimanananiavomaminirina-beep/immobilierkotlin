<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $agents = User::where('role', 'agent')->get();

        $jp  = $agents->firstWhere('name', 'Jean-Pierre');
        $mc  = $agents->firstWhere('name', 'Marie-Claire');
        $ant = $agents->firstWhere('name', 'Antony');

        $properties = [

            // 1
            ['title' => 'Villa moderne avec piscine à Ivandry', 'description' => 'Magnifique villa de 5 pièces avec piscine et jardin paysager. Vue panoramique sur la capitale.', 'price' => 350000000, 'surface' => 320, 'type' => 'vente', 'category' => 'maison', 'address' => 'Lot III-B Ivandry', 'city' => 'Antananarivo', 'latitude' => -18.8792, 'longitude' => 47.5479, 'is_available' => true, 'user_id' => $jp->id],

            // 2
            ['title' => 'Appartement F3 centre-ville Analakely', 'description' => 'Bel appartement au cœur de la ville, proche de toutes commodités. Cuisine équipée, parquet en bois.', 'price' => 1200000, 'surface' => 85, 'type' => 'location', 'category' => 'appartement', 'address' => 'Rue Rainitovo Analakely', 'city' => 'Antananarivo', 'latitude' => -18.9099, 'longitude' => 47.5362, 'is_available' => true, 'user_id' => $mc->id],

            // 3
            ['title' => 'Maison familiale à Ambatobe', 'description' => 'Grande maison familiale sur terrain de 1000 m². Quartier résidentiel calme et sécurisé.', 'price' => 180000000, 'surface' => 210, 'type' => 'vente', 'category' => 'maison', 'address' => 'Ambatobe Hauteur', 'city' => 'Antananarivo', 'latitude' => -18.8650, 'longitude' => 47.5320, 'is_available' => true, 'user_id' => $ant->id],

            // 4
            ['title' => 'Studio meublé à Tsiadana', 'description' => 'Studio entièrement meublé, idéal pour étudiant ou jeune professionnel. Proche université.', 'price' => 450000, 'surface' => 35, 'type' => 'location', 'category' => 'appartement', 'address' => 'Tsiadana Campus', 'city' => 'Antananarivo', 'latitude' => -18.9180, 'longitude' => 47.5280, 'is_available' => true, 'user_id' => $jp->id],

            // 5
            ['title' => 'Terrain constructible à Talatamaty', 'description' => 'Terrain plat de 500 m² en zone résidentielle. Viabilisé, accès bitumé.', 'price' => 45000000, 'surface' => 500, 'type' => 'vente', 'category' => 'terrain', 'address' => 'Talatamaty Route principale', 'city' => 'Antananarivo', 'latitude' => -18.8420, 'longitude' => 47.4820, 'is_available' => true, 'user_id' => $mc->id],

            // 6
            ['title' => 'Villa à Ambohimangakely', 'description' => 'Villa contemporaine avec belle vue. 4 chambres, grande salle de séjour, terrasse.', 'price' => 260000000, 'surface' => 240, 'type' => 'vente', 'category' => 'maison', 'address' => 'Ambohimangakely centre', 'city' => 'Antananarivo', 'latitude' => -18.9120, 'longitude' => 47.5820, 'is_available' => true, 'user_id' => $ant->id],

            // 7
            ['title' => 'Local commercial Behoririka', 'description' => 'Local commercial de 120 m² en rez-de-chaussée, grande vitrine, forte affluence piétonne.', 'price' => 3500000, 'surface' => 120, 'type' => 'location', 'category' => 'bureau', 'address' => 'Rue Behoririka', 'city' => 'Antananarivo', 'latitude' => -18.9050, 'longitude' => 47.5300, 'is_available' => true, 'user_id' => $jp->id],

            // 8
            ['title' => 'Appartement F4 à Faravohitra', 'description' => 'Spacieux appartement vue haute-ville. Séjour double, cuisine américaine, balcon panoramique.', 'price' => 120000000, 'surface' => 130, 'type' => 'vente', 'category' => 'appartement', 'address' => 'Faravohitra Hauteurs', 'city' => 'Antananarivo', 'latitude' => -18.8980, 'longitude' => 47.5380, 'is_available' => true, 'user_id' => $mc->id],

            // 9
            ['title' => 'Maison à louer Ambohipo', 'description' => 'Maison de 3 chambres avec jardin, garage double. Quartier calme proche lycée français.', 'price' => 2200000, 'surface' => 160, 'type' => 'location', 'category' => 'maison', 'address' => 'Ambohipo Quartier résidentiel', 'city' => 'Antananarivo', 'latitude' => -18.8890, 'longitude' => 47.5550, 'is_available' => true, 'user_id' => $ant->id],

            // 10
            ['title' => 'Terrain à bâtir Ambohijanaka', 'description' => 'Terrain de 800 m² plat et viabilisé. Zone calme, titre foncier disponible.', 'price' => 60000000, 'surface' => 800, 'type' => 'vente', 'category' => 'terrain', 'address' => 'Ambohijanaka', 'city' => 'Antananarivo', 'latitude' => -18.8750, 'longitude' => 47.5100, 'is_available' => true, 'user_id' => $jp->id],

            // 11
            ['title' => 'Villa luxe panoramique Ankadivato', 'description' => 'Résidence de prestige. Piscine à débordement, home cinéma, domotique, sécurité biométrique.', 'price' => 650000000, 'surface' => 480, 'type' => 'vente', 'category' => 'maison', 'address' => 'Ankadivato Résidence Prestige', 'city' => 'Antananarivo', 'latitude' => -18.8810, 'longitude' => 47.5450, 'is_available' => true, 'user_id' => $mc->id],

            // 12
            ['title' => 'F2 neuf Ankadimbahoaka', 'description' => 'Appartement neuf dans résidence fermée, piscine commune, gardien, interphone.', 'price' => 75000000, 'surface' => 68, 'type' => 'vente', 'category' => 'appartement', 'address' => 'Ankadimbahoaka Résidence Verte', 'city' => 'Antananarivo', 'latitude' => -18.9350, 'longitude' => 47.5180, 'is_available' => true, 'user_id' => $ant->id],

            // 13
            ['title' => 'Bureau open-space Ankorondrano', 'description' => 'Plateau de bureaux 200 m², climatisé, fibre optique, parking entreprise.', 'price' => 8000000, 'surface' => 200, 'type' => 'location', 'category' => 'bureau', 'address' => 'Ankorondrano Business District', 'city' => 'Antananarivo', 'latitude' => -18.8920, 'longitude' => 47.5250, 'is_available' => true, 'user_id' => $jp->id],

            // 14
            ['title' => 'Maison traditionnelle Ambohitrarahaba', 'description' => 'Charmante maison malgache rénovée, murs en pierre, tuiles anciennes, jardin arboré 600 m².', 'price' => 95000000, 'surface' => 150, 'type' => 'vente', 'category' => 'maison', 'address' => 'Ambohitrarahaba', 'city' => 'Antananarivo', 'latitude' => -18.8690, 'longitude' => 47.5600, 'is_available' => true, 'user_id' => $mc->id],

            // 15
            ['title' => 'Appartement meublé Antsahavola', 'description' => 'Appartement haut standing entièrement meublé. Idéal expatriés et missions professionnelles.', 'price' => 3800000, 'surface' => 110, 'type' => 'location', 'category' => 'appartement', 'address' => 'Antsahavola Hauteurs', 'city' => 'Antananarivo', 'latitude' => -18.9060, 'longitude' => 47.5340, 'is_available' => true, 'user_id' => $ant->id],

            // 16
            ['title' => 'Villa de caractère Soarano', 'description' => 'Villa idéale profession libérale ou habitation. Grand espace de réception, proche centre-ville.', 'price' => 195000000, 'surface' => 280, 'type' => 'vente', 'category' => 'maison', 'address' => 'Soarano Centre', 'city' => 'Antananarivo', 'latitude' => -18.9140, 'longitude' => 47.5310, 'is_available' => true, 'user_id' => $jp->id],

            // 17
            ['title' => 'Studio économique Isotry', 'description' => 'Studio bien situé proche du marché central et transports. Eau et électricité inclus.', 'price' => 300000, 'surface' => 28, 'type' => 'location', 'category' => 'appartement', 'address' => 'Isotry Marché', 'city' => 'Antananarivo', 'latitude' => -18.9210, 'longitude' => 47.5240, 'is_available' => true, 'user_id' => $mc->id],

            // 18
            ['title' => 'Grand terrain Ambohidratrimo', 'description' => 'Terrain constructible de 1500 m², légèrement en pente, beau panorama. Zone résidentielle.', 'price' => 40000000, 'surface' => 1500, 'type' => 'vente', 'category' => 'terrain', 'address' => 'Ambohidratrimo', 'city' => 'Antananarivo', 'latitude' => -18.7730, 'longitude' => 47.4690, 'is_available' => true, 'user_id' => $ant->id],

            // 19
            ['title' => 'Maison F5 Bel Air', 'description' => 'Grande maison familiale dans le quartier Bel Air, jardin, garage, très bon état général.', 'price' => 145000000, 'surface' => 190, 'type' => 'vente', 'category' => 'maison', 'address' => 'Bel Air Antananarivo', 'city' => 'Antananarivo', 'latitude' => -18.8950, 'longitude' => 47.5410, 'is_available' => true, 'user_id' => $jp->id],

            // 20
            ['title' => 'Appartement F2 Mahamasina', 'description' => 'Appartement bien entretenu face au stade. Séjour lumineux, cuisine séparée, immeuble sécurisé.', 'price' => 900000, 'surface' => 60, 'type' => 'location', 'category' => 'appartement', 'address' => 'Mahamasina Stade', 'city' => 'Antananarivo', 'latitude' => -18.9200, 'longitude' => 47.5360, 'is_available' => true, 'user_id' => $mc->id],
        ];

        foreach ($properties as $data) {
            Property::create($data);
        }
    }
}