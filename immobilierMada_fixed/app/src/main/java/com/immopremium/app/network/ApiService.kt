package com.immopremium.app.network

import com.immopremium.app.model.Property
import retrofit2.Response
import retrofit2.http.*

// ── Wrappers réponse API ──────────────────────────────────────────────────────

data class ApiResponse<T>(
    val success: Boolean,
    val message: String,
    val data: T?
)

data class PropertiesData(
    val properties: List<PropertyApi>,
    val pagination: Pagination? // Rendu optionnel pour éviter les crashs de lecture
)

data class PropertyData(
    val property: PropertyApi
)

data class AuthData(
    val token: String,
    val user: UserApi
)

data class FavoritesData(
    val favorites: List<FavoriteApi>,
    val pagination: Pagination? // Rendu optionnel
)

data class VisitsData(
    val visits: List<VisitApi>
)

data class Pagination(
    val current_page: Int,
    val last_page: Int,
    val per_page: Int,
    val total: Int
)

// ── Modèles réseau ────────────────────────────────────────────────────────────

data class PropertyApi(
    val id: Int,
    val title: String,
    val description: String?,
    val price: Double,
    val surface: Double,
    val type: String,       
    val category: String,   
    val address: String,
    val city: String,
    val latitude: Double?,
    val longitude: Double?,
    val is_available: Boolean,
    val images: List<ImageApi>,
    val agent: AgentApi?,
    val created_at: String?,
    val distance_km: Double?
)

data class ImageApi(
    val id: Int,
    val url: String,
    val is_primary: Boolean
)

data class AgentApi(
    val id: Int,
    val name: String,
    val phone: String?
)

data class UserApi(
    val id: Int,
    val name: String,
    val email: String,
    val role: String,
    val phone: String?
)

data class FavoriteApi(
    val id: Int,
    val property: FavoritePropertyApi,
    val created_at: String?
)

data class FavoritePropertyApi(
    val id: Int,
    val title: String,
    val price: Double,
    val surface: Double,
    val type: String,
    val category: String,
    val city: String,
    val is_available: Boolean,
    val image: String?
)

data class VisitApi(
    val id: Int,
    val property: VisitPropertyApi,
    val date: String,
    val message: String?,
    val status: String,
    val created_at: String?
)

data class VisitPropertyApi(
    val id: Int,
    val title: String,
    val city: String,
    val address: String
)

// ── Requêtes ──────────────────────────────────────────────────────────────────

data class LoginRequest(val email: String, val password: String)
data class RegisterRequest(val name: String, val email: String, val password: String, val password_confirmation: String)
data class VisitRequest(val property_id: Int, val date: String, val message: String?)

// ── Interface Retrofit ────────────────────────────────────────────────────────

interface ApiService {

    @POST("login")
    suspend fun login(@Body request: LoginRequest): Response<ApiResponse<AuthData>>

    @POST("register")
    suspend fun register(@Body request: RegisterRequest): Response<ApiResponse<AuthData>>

    @POST("logout")
    suspend fun logout(@Header("Authorization") token: String): Response<ApiResponse<Unit>>

    @GET("properties")
    suspend fun getProperties(
        @Query("type") type: String? = null,
        @Query("category") category: String? = null,
        @Query("prix_min") prixMin: Double? = null,
        @Query("prix_max") prixMax: Double? = null,
        @Query("city") city: String? = null,
        @Query("per_page") perPage: Int = 50,
        @Query("page") page: Int = 1
    ): Response<ApiResponse<PropertiesData>>

    @GET("properties/{id}")
    suspend fun getProperty(@Path("id") id: Int): Response<ApiResponse<PropertyData>>

    @GET("favorites")
    suspend fun getFavorites(
        @Header("Authorization") token: String
    ): Response<ApiResponse<FavoritesData>>

    @POST("favorites/{propertyId}")
    suspend fun addFavorite(
        @Header("Authorization") token: String,
        @Path("propertyId") propertyId: Int
    ): Response<ApiResponse<Any?>>

    @DELETE("favorites/{propertyId}")
    suspend fun removeFavorite(
        @Header("Authorization") token: String,
        @Path("propertyId") propertyId: Int
    ): Response<ApiResponse<Any?>>

    @GET("visits")
    suspend fun getVisits(
        @Header("Authorization") token: String
    ): Response<ApiResponse<VisitsData>>

    @POST("visits")
    suspend fun createVisit(
        @Header("Authorization") token: String,
        @Body request: VisitRequest
    ): Response<ApiResponse<Unit>>
}
