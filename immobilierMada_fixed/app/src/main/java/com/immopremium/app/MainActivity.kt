package com.immopremium.app

import android.os.Bundle
import androidx.appcompat.app.AppCompatActivity
import androidx.fragment.app.Fragment
import com.immopremium.app.databinding.ActivityMainBinding
import com.immopremium.app.ui.favorites.FavoritesFragment
import com.immopremium.app.ui.map.MapFragment
import com.immopremium.app.ui.profile.ProfileFragment
import com.immopremium.app.ui.properties.PropertiesFragment

class MainActivity : AppCompatActivity() {

    private lateinit var binding: ActivityMainBinding

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityMainBinding.inflate(layoutInflater)
        setContentView(binding.root)

        setupBottomNavigation()

        // Fragment par défaut
        if (savedInstanceState == null) {
            loadFragment(PropertiesFragment())
        }
    }

    private fun setupBottomNavigation() {
        binding.bottomNavigation.setOnItemSelectedListener { item ->
            val fragment: Fragment = when (item.itemId) {
                R.id.nav_listings -> PropertiesFragment()
                R.id.nav_map -> MapFragment()
                R.id.nav_favorites -> FavoritesFragment()
                R.id.nav_profile -> ProfileFragment()
                else -> PropertiesFragment()
            }
            loadFragment(fragment)
            true
        }
    }

    private fun loadFragment(fragment: Fragment) {
        supportFragmentManager.beginTransaction()
            .replace(R.id.fragment_container, fragment)
            .commit()
    }
}
