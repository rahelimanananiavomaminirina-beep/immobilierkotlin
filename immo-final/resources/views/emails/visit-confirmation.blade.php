<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification de visite</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f0f4f8;
            color: #2d3748;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        .header h1 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .header p {
            font-size: 14px;
            opacity: 0.85;
        }
        .badge {
            display: inline-block;
            background: rgba(255,255,255,0.25);
            border-radius: 20px;
            padding: 6px 18px;
            font-size: 13px;
            font-weight: 600;
            margin-top: 12px;
        }
        .content {
            padding: 36px 30px;
        }
        .greeting {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 24px;
            line-height: 1.6;
        }
        .info-card {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .info-card h3 {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #718096;
            margin-bottom: 16px;
            font-weight: 600;
        }
        .info-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px;
            gap: 12px;
        }
        .info-row:last-child { margin-bottom: 0; }
        .info-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .info-label {
            font-size: 11px;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .info-value {
            font-size: 14px;
            color: #2d3748;
            font-weight: 500;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .status-pending   { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .status-done      { background: #dbeafe; color: #1e40af; }
        .message-box {
            background: #fffbeb;
            border-left: 4px solid #f6ad55;
            border-radius: 0 8px 8px 0;
            padding: 14px 18px;
            margin-top: 16px;
            font-style: italic;
            font-size: 14px;
            color: #744210;
            line-height: 1.6;
        }
        .footer {
            background: #f7fafc;
            border-top: 1px solid #e2e8f0;
            padding: 24px 30px;
            text-align: center;
        }
        .footer p {
            font-size: 12px;
            color: #a0aec0;
            line-height: 1.6;
        }
        .footer .brand {
            font-weight: 700;
            color: #667eea;
        }
    </style>
</head>
<body>
<div class="container">

    <!-- HEADER -->
    <div class="header">
        @if($recipientType === 'client')
            <h1>🏠 Demande de visite reçue</h1>
            <p>Votre demande a bien été transmise à l'agent</p>
            <div class="badge">⏳ En attente de confirmation</div>
        @elseif($recipientType === 'agent')
            <h1>📅 Nouvelle visite demandée</h1>
            <p>Un client souhaite visiter l'un de vos biens</p>
            <div class="badge">À traiter</div>
        @else
            <h1>🔔 Mise à jour de votre visite</h1>
            <p>Le statut de votre visite a changé</p>
            @php
                $statusLabels = [
                    'confirmed' => '✅ Visite confirmée',
                    'cancelled' => '❌ Visite annulée',
                    'done'      => '🎉 Visite terminée',
                ];
            @endphp
            <div class="badge">{{ $statusLabels[$visit->status] ?? ucfirst($visit->status) }}</div>
        @endif
    </div>

    <!-- CONTENT -->
    <div class="content">

        <p class="greeting">
            @if($recipientType === 'client')
                Bonjour <strong>{{ $visit->client?->name ?? 'Client' }}</strong>,<br>
                Votre demande de visite a été envoyée avec succès. L'agent vous contactera pour confirmer le rendez-vous.
            @elseif($recipientType === 'agent')
                Bonjour <strong>{{ $visit->agent?->name ?? 'Agent' }}</strong>,<br>
                Vous avez reçu une nouvelle demande de visite. Veuillez confirmer ou proposer un autre créneau.
            @else
                Bonjour <strong>{{ $visit->client?->name ?? 'Client' }}</strong>,<br>
                L'agent a mis à jour le statut de votre visite. Retrouvez les détails ci-dessous.
            @endif
        </p>

        <!-- Détails du bien -->
        <div class="info-card">
            <h3>🏘 Bien immobilier</h3>

            <div class="info-row">
                <div style="flex:1">
                    <div class="info-label">Titre</div>
                    <div class="info-value">{{ $visit->property?->title ?? 'N/A' }}</div>
                </div>
            </div>

            <div class="info-row">
                <div style="flex:1">
                    <div class="info-label">Adresse</div>
                    <div class="info-value">{{ $visit->property?->address ?? '' }}, {{ $visit->property?->city ?? '' }}</div>
                </div>
            </div>
        </div>

        <!-- Détails de la visite -->
        <div class="info-card">
            <h3>📋 Détails de la visite</h3>

            <div class="info-row">
                <div style="flex:1">
                    <div class="info-label">Date et heure</div>
                    <div class="info-value">
                        📅 {{ $visit->scheduled_at?->format('d/m/Y') }}
                        &nbsp;à&nbsp;
                        🕐 {{ $visit->scheduled_at?->format('H:i') }}
                    </div>
                </div>
            </div>

            <div class="info-row">
                <div style="flex:1">
                    <div class="info-label">Statut</div>
                    <div class="info-value">
                        @php
                            $statusClasses = [
                                'pending'   => 'status-pending',
                                'confirmed' => 'status-confirmed',
                                'cancelled' => 'status-cancelled',
                                'done'      => 'status-done',
                            ];
                            $statusLabels2 = [
                                'pending'   => 'En attente',
                                'confirmed' => 'Confirmée',
                                'cancelled' => 'Annulée',
                                'done'      => 'Terminée',
                            ];
                        @endphp
                        <span class="status-badge {{ $statusClasses[$visit->status] ?? '' }}">
                            {{ $statusLabels2[$visit->status] ?? ucfirst($visit->status) }}
                        </span>
                    </div>
                </div>
            </div>

            @if($recipientType === 'agent')
            <div class="info-row">
                <div style="flex:1">
                    <div class="info-label">Client</div>
                    <div class="info-value">
                        {{ $visit->client?->name }}
                        @if($visit->client?->phone)
                            — {{ $visit->client->phone }}
                        @endif
                        @if($visit->client?->email)
                            <br><small style="color:#718096">{{ $visit->client->email }}</small>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            @if($visit->message)
                <div class="message-box">
                    💬 <strong>Message :</strong><br>
                    {{ $visit->message }}
                </div>
            @endif
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>
            Cet email a été envoyé automatiquement par <span class="brand">Immo Premium</span>.<br>
            Veuillez ne pas répondre directement à cet email.<br>
            © {{ date('Y') }} Immo Premium Madagascar. Tous droits réservés.
        </p>
    </div>

</div>
</body>
</html>
