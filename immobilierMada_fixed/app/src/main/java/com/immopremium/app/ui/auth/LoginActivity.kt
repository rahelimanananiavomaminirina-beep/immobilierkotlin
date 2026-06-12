package com.immopremium.app.ui.auth

import android.content.Intent
import android.os.Bundle
import android.view.View
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.lifecycleScope
import com.immopremium.app.MainActivity
import com.immopremium.app.data.SessionManager
import com.immopremium.app.databinding.ActivityLoginBinding
import com.immopremium.app.network.LoginRequest
import com.immopremium.app.network.RegisterRequest
import com.immopremium.app.network.RetrofitClient
import com.google.android.material.tabs.TabLayout
import kotlinx.coroutines.launch

class LoginActivity : AppCompatActivity() {

    private lateinit var binding: ActivityLoginBinding
    private lateinit var sessionManager: SessionManager
    private var isLoginMode = true

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityLoginBinding.inflate(layoutInflater)
        setContentView(binding.root)
        sessionManager = SessionManager(this)
        setupTabs()
        setupListeners()
    }

    private fun setupTabs() {
        binding.tabLayoutAuth.addOnTabSelectedListener(object : TabLayout.OnTabSelectedListener {
            override fun onTabSelected(tab: TabLayout.Tab?) {
                isLoginMode = tab?.position == 0
                updateUiMode()
            }
            override fun onTabUnselected(tab: TabLayout.Tab?) {}
            override fun onTabReselected(tab: TabLayout.Tab?) {}
        })
    }

    private fun updateUiMode() {
        if (isLoginMode) {
            binding.textInputLayoutName.visibility = View.GONE
            binding.textInputLayoutPhone.visibility = View.GONE
            binding.textInputLayoutConfirmPassword.visibility = View.GONE
            binding.buttonAuth.text = "Se connecter"
            binding.textViewTitle.text = "Bon retour !"
        } else {
            binding.textInputLayoutName.visibility = View.VISIBLE
            binding.textInputLayoutPhone.visibility = View.VISIBLE
            binding.textInputLayoutConfirmPassword.visibility = View.VISIBLE
            binding.buttonAuth.text = "S'inscrire"
            binding.textViewTitle.text = "Créer un compte"
        }
    }

    private fun setupListeners() {
        binding.buttonAuth.setOnClickListener {
            if (validateForm()) {
                if (isLoginMode) doLogin() else doRegister()
            }
        }
        binding.buttonSkip.setOnClickListener {
            startActivity(Intent(this, MainActivity::class.java))
            finish()
        }
    }

    private fun doLogin() {
        setLoading(true)
        val email    = binding.editTextEmail.text.toString()
        val password = binding.editTextPassword.text.toString()

        lifecycleScope.launch {
            try {
                val response = RetrofitClient.api.login(LoginRequest(email, password))
                if (response.isSuccessful && response.body()?.success == true) {
                    val auth = response.body()!!.data!!
                    sessionManager.saveSession(
                        token = auth.token,
                        name  = auth.user.name,
                        email = auth.user.email,
                        role  = auth.user.role,
                        phone = auth.user.phone
                    )
                    startActivity(Intent(this@LoginActivity, MainActivity::class.java))
                    finish()
                } else {
                    val msg = response.body()?.message ?: "Email ou mot de passe incorrect"
                    Toast.makeText(this@LoginActivity, msg, Toast.LENGTH_LONG).show()
                }
            } catch (e: Exception) {
                Toast.makeText(this@LoginActivity, "Erreur réseau : ${e.message}", Toast.LENGTH_LONG).show()
            } finally {
                setLoading(false)
            }
        }
    }

    private fun doRegister() {
        setLoading(true)
        val name     = binding.editTextName.text.toString()
        val email    = binding.editTextEmail.text.toString()
        val password = binding.editTextPassword.text.toString()

        lifecycleScope.launch {
            try {
                val response = RetrofitClient.api.register(
                    RegisterRequest(name, email, password, password)
                )
                if (response.isSuccessful && response.body()?.success == true) {
                    val auth = response.body()!!.data!!
                    sessionManager.saveSession(
                        token = auth.token,
                        name  = auth.user.name,
                        email = auth.user.email,
                        role  = auth.user.role,
                        phone = auth.user.phone
                    )
                    startActivity(Intent(this@LoginActivity, MainActivity::class.java))
                    finish()
                } else {
                    val msg = response.body()?.message ?: "Erreur lors de l'inscription"
                    Toast.makeText(this@LoginActivity, msg, Toast.LENGTH_LONG).show()
                }
            } catch (e: Exception) {
                Toast.makeText(this@LoginActivity, "Erreur réseau : ${e.message}", Toast.LENGTH_LONG).show()
            } finally {
                setLoading(false)
            }
        }
    }

    private fun setLoading(loading: Boolean) {
        binding.buttonAuth.isEnabled = !loading
        binding.buttonAuth.text = if (loading) "..." else if (isLoginMode) "Se connecter" else "S'inscrire"
    }

    private fun validateForm(): Boolean {
        val email    = binding.editTextEmail.text.toString()
        val password = binding.editTextPassword.text.toString()
        if (!android.util.Patterns.EMAIL_ADDRESS.matcher(email).matches()) {
            binding.editTextEmail.error = "Email invalide"
            return false
        }
        if (password.length < 6) {
            binding.editTextPassword.error = "Mot de passe trop court (min 6 car.)"
            return false
        }
        if (!isLoginMode) {
            val name = binding.editTextName.text.toString()
            val confirm = binding.editTextConfirmPassword.text.toString()
            if (name.isEmpty()) { binding.editTextName.error = "Nom requis"; return false }
            if (password != confirm) { binding.editTextConfirmPassword.error = "Mots de passe différents"; return false }
        }
        return true
    }
}