<?php
namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VisitConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param Appointment $visit
     * @param string $recipientType 'client' | 'agent' | 'status_update'
     */
    public function __construct(
        public Appointment $visit,
        public string $recipientType = 'client'
    ) {}

    public function envelope(): Envelope
    {
        $subjects = [
            'client'        => '✅ Confirmation de votre demande de visite',
            'agent'         => '📅 Nouvelle demande de visite reçue',
            'status_update' => '🔔 Mise à jour de votre visite — ' . ucfirst($this->visit->status),
        ];

        return new Envelope(
            subject: $subjects[$this->recipientType] ?? 'Notification de visite',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.visit-confirmation',
            with: [
                'visit'         => $this->visit,
                'recipientType' => $this->recipientType,
            ],
        );
    }
}
