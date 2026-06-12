package com.immopremium.app.data

import android.content.Context
import androidx.datastore.preferences.core.edit
import androidx.datastore.preferences.core.stringPreferencesKey
import androidx.datastore.preferences.preferencesDataStore
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.flow.map

private val Context.dataStore by preferencesDataStore(name = "session")

class SessionManager(private val context: Context) {

    companion object {
        private val KEY_TOKEN = stringPreferencesKey("token")
        private val KEY_NAME  = stringPreferencesKey("user_name")
        private val KEY_EMAIL = stringPreferencesKey("user_email")
        private val KEY_ROLE  = stringPreferencesKey("user_role")
        private val KEY_PHONE = stringPreferencesKey("user_phone")
    }

    suspend fun saveSession(token: String, name: String, email: String, role: String, phone: String?) {
        context.dataStore.edit {
            it[KEY_TOKEN] = token
            it[KEY_NAME]  = name
            it[KEY_EMAIL] = email
            it[KEY_ROLE]  = role
            it[KEY_PHONE] = phone ?: ""
        }
    }

    suspend fun getToken(): String? =
        context.dataStore.data.map { it[KEY_TOKEN] }.first()

    suspend fun getUserName(): String? =
        context.dataStore.data.map { it[KEY_NAME] }.first()

    suspend fun getUserEmail(): String? =
        context.dataStore.data.map { it[KEY_EMAIL] }.first()

    suspend fun getUserRole(): String? =
        context.dataStore.data.map { it[KEY_ROLE] }.first()

    suspend fun getUserPhone(): String? =
        context.dataStore.data.map { it[KEY_PHONE] }.first()

    suspend fun isLoggedIn(): Boolean = !getToken().isNullOrEmpty()

    suspend fun clearSession() {
        context.dataStore.edit { it.clear() }
    }

    fun bearerToken(token: String) = "Bearer $token"
}
