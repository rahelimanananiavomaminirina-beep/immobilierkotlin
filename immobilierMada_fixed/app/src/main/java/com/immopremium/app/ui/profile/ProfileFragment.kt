package com.immopremium.app.ui.profile

import android.content.Intent
import android.os.Bundle
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.Toast
import androidx.fragment.app.Fragment
import androidx.lifecycle.lifecycleScope
import com.immopremium.app.R
import com.immopremium.app.data.SessionManager
import com.immopremium.app.databinding.FragmentProfileBinding
import com.immopremium.app.network.RetrofitClient
import com.immopremium.app.ui.auth.LoginActivity
import com.google.android.material.bottomnavigation.BottomNavigationView
import kotlinx.coroutines.launch

class ProfileFragment : Fragment() {

    private var _binding: FragmentProfileBinding? = null
    private val binding get() = _binding!!
    private lateinit var sessionManager: SessionManager

    override fun onCreateView(inflater: LayoutInflater, container: ViewGroup?, savedInstanceState: Bundle?): View {
        _binding = FragmentProfileBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)
        sessionManager = SessionManager(requireContext())
        setupUi()
        setupClickListeners()
    }

    override fun onResume() {
        super.onResume()
        setupUi()
    }

    private fun setupUi() {
        viewLifecycleOwner.lifecycleScope.launch {
            val loggedIn = sessionManager.isLoggedIn()
            if (loggedIn) {
                binding.layoutLoggedIn.visibility = View.VISIBLE
                binding.layoutLoggedOut.visibility = View.GONE
                binding.textViewUserName.text  = sessionManager.getUserName() ?: "Utilisateur"
                binding.textViewUserEmail.text = sessionManager.getUserEmail() ?: ""
            } else {
                binding.layoutLoggedIn.visibility = View.GONE
                binding.layoutLoggedOut.visibility = View.VISIBLE
            }
        }
    }

    private fun setupClickListeners() {
        binding.buttonLogin.setOnClickListener {
            startActivity(Intent(requireContext(), LoginActivity::class.java))
        }

        binding.buttonLogout.setOnClickListener {
            viewLifecycleOwner.lifecycleScope.launch {
                try {
                    val token = sessionManager.getToken()
                    if (!token.isNullOrEmpty()) {
                        RetrofitClient.api.logout(sessionManager.bearerToken(token))
                    }
                } catch (e: Exception) {
                    // Même si l'appel réseau échoue, on efface la session locale
                } finally {
                    sessionManager.clearSession()
                    setupUi()
                    Toast.makeText(requireContext(), "Déconnecté", Toast.LENGTH_SHORT).show()
                }
            }
        }

        binding.itemMyFavorites.setOnClickListener {
            // Redirige vers l'onglet Favoris de la barre de navigation
            activity?.findViewById<BottomNavigationView>(R.id.bottom_navigation)?.selectedItemId = R.id.nav_favorites
        }

        binding.itemMyVisits.setOnClickListener {
            // Ouvre l'activité des visites
            startActivity(Intent(requireContext(), VisitsActivity::class.java))
        }

        binding.itemSettings.setOnClickListener {
            Toast.makeText(requireContext(), "Paramètres v1.0.0", Toast.LENGTH_SHORT).show()
        }
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }
}
