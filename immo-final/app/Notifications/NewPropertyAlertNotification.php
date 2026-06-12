<?php
namespace App\Notifications;

use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewPropertyAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Property $property) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if ($notifiable->fcm_token) {
            $channels[] = 'fcm';
        }

        return $channels;
    }

    /**
     * Payload stocké en base (notifications table).
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type'        => 'new_property_alert',
            'property_id' => $this->property->id,
            'title'       => '🏠 Nouveau bien correspond à votre alerte',
            'body'        => $this->property->title . ' — ' . $this->property->city,
            'price'       => $this->property->price,
            'city'        => $this->property->city,
        ];
    }

    /**
     * Payload FCM envoyé via HTTP v1 API (si driver fcm disponible).
     * Structure compatible avec kreait/laravel-firebase ou similar.
     */
    public function toFcm(object $notifiable): array
    {
        return [
            'token'        => $notifiable->fcm_token,
            'notification' => [
                'title' => '🏠 Nouveau bien disponible',
                'body'  => $this->property->title . ' à ' . $this->property->city
                         . ' — ' . number_format($this->property->price / 1_000_000, 1) . ' M Ar',
            ],
            'data' => [
                'type'        => 'new_property_alert',
                'property_id' => (string) $this->property->id,
                'city'        => $this->property->city,
                'price'       => (string) $this->property->price,
            ],
        ];
    }

    /**
     * Fallback : envoi FCM via cURL si aucun package dédié n'est installé.
     * Appelé manuellement depuis PropertyController::triggerAlerts().
     */
    public static function sendViaCurl(string $fcmToken, Property $property): void
    {
        $serverKey = config('services.fcm.server_key', env('FCM_SERVER_KEY'));
        if (!$serverKey || !$fcmToken) return;

        $payload = json_encode([
            'to'           => $fcmToken,
            'notification' => [
                'title' => '🏠 Nouveau bien disponible',
                'body'  => $property->title . ' à ' . $property->city,
                'sound' => 'default',
            ],
            'data' => [
                'type'        => 'new_property_alert',
                'property_id' => (string) $property->id,
                'city'        => $property->city,
                'price'       => (string) $property->price,
            ],
        ]);

        $ch = curl_init('https://fcm.googleapis.com/fcm/send');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: key=' . $serverKey,
            ],
            CURLOPT_TIMEOUT        => 5,
        ]);
        curl_exec($ch);
        curl_close($ch);
    }
}
