<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande de RDV</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fb; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 30px auto; background: white;
                     border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #1e3a8a, #1d4ed8);
                  padding: 40px 30px; text-align: center; color: white; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 8px 0 0; opacity: 0.8; font-size: 14px; }
        .badge { display: inline-block; background: rgba(255,255,255,0.2);
                 padding: 6px 16px; border-radius: 20px; font-size: 12px;
                 margin-bottom: 12px; }
        .body { padding: 32px 30px; }
        .alert { background: #fef3c7; border: 1px solid #f59e0b; border-radius: 10px;
                 padding: 14px 18px; margin-bottom: 24px; font-size: 14px; color: #92400e; }
        .section-title { font-size: 13px; font-weight: bold; color: #6b7280;
                         text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px; }
        .info-item { background: #f8fafc; border-radius: 10px; padding: 14px; }
        .info-label { font-size: 11px; color: #9ca3af; margin-bottom: 4px; text-transform: uppercase; }
        .info-value { font-size: 15px; font-weight: bold; color: #1f2937; }
        .message-box { background: #f0f9ff; border-left: 4px solid #3b82f6;
                       border-radius: 0 10px 10px 0; padding: 16px; margin-bottom: 24px; }
        .message-box p { margin: 0; color: #374151; font-size: 14px; line-height: 1.6; }
        .actions { text-align: center; margin: 28px 0; }
        .btn { display: inline-block; padding: 14px 32px; border-radius: 12px;
               font-weight: bold; font-size: 14px; text-decoration: none; margin: 6px; }
        .btn-primary { background: #1d4ed8; color: white; }
        .btn-green { background: #16a34a; color: white; }
        .btn-whatsapp { background: #25d366; color: white; }
        .footer { background: #f8fafc; padding: 20px 30px; text-align: center;
                  font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
        .tag { display: inline-block; background: #dbeafe; color: #1d4ed8;
               font-size: 11px; padding: 4px 10px; border-radius: 6px; margin: 2px; }
    </style>
</head>
<body>
    <div class="container">

        <!-- Header -->
        <div class="header">
            <div class="badge">🦷 Cabinet Dentaire</div>
            <h1>📅 Nouvelle demande de RDV</h1>
            <p>Reçue le {{ now()->format('d/m/Y à H:i') }}</p>
        </div>

        <!-- Body -->
        <div class="body">

            <!-- Alerte -->
            <div class="alert">
                ⚡ <strong>Action requise :</strong>
                Contactez ce patient rapidement pour confirmer son rendez-vous.
            </div>

            <!-- Identité -->
            <p class="section-title">👤 Informations du patient</p>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Prénom</div>
                    <div class="info-value">{{ $demande->prenom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Nom</div>
                    <div class="info-value">{{ $demande->nom }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">📞 Téléphone</div>
                    <div class="info-value" style="color:#1d4ed8">{{ $demande->telephone }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">✉️ Email</div>
                    <div class="info-value" style="font-size:13px">
                        {{ $demande->email ?: '—' }}
                    </div>
                </div>
            </div>

            <!-- Demande -->
            <p class="section-title">🏥 Détails de la demande</p>
            <div class="info-grid">
                @if($demande->service_souhaite)
                <div class="info-item">
                    <div class="info-label">Service souhaité</div>
                    <div class="info-value">{{ $demande->service_souhaite }}</div>
                </div>
                @endif
                @if($demande->dentiste_souhaite)
                <div class="info-item">
                    <div class="info-label">Dentiste souhaité</div>
                    <div class="info-value">Dr. {{ $demande->dentiste_souhaite }}</div>
                </div>
                @endif
                @if($demande->date_souhaitee)
                <div class="info-item">
                    <div class="info-label">📅 Date souhaitée</div>
                    <div class="info-value" style="color:#16a34a">
                        {{ $demande->date_souhaitee->format('d/m/Y') }}
                    </div>
                </div>
                @endif
                <div class="info-item">
                    <div class="info-label">Statut</div>
                    <div class="info-value">
                        <span class="tag">🔔 Nouvelle demande</span>
                    </div>
                </div>
            </div>

            <!-- Message -->
            @if($demande->message)
            <p class="section-title">💬 Message du patient</p>
            <div class="message-box">
                <p>{{ $demande->message }}</p>
            </div>
            @endif

            <!-- Boutons d'action -->
            <div class="actions">
                <p style="color:#6b7280; font-size:13px; margin-bottom:16px">
                    Contactez le patient via :
                </p>
                <a href="tel:{{ $demande->telephone }}" class="btn btn-primary">
                    📞 Appeler {{ $demande->telephone }}
                </a>
                <a href="https://wa.me/212{{ ltrim($demande->telephone, '0') }}"
                   class="btn btn-whatsapp">
                    💬 WhatsApp
                </a>
                @if($demande->email)
                <a href="mailto:{{ $demande->email }}" class="btn btn-green">
                    ✉️ Répondre par email
                </a>
                @endif
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                📍 Cabinet Dentaire — 123 Rue Mohammed V, Casablanca<br>
                Cette notification a été envoyée automatiquement depuis votre système de gestion.
            </p>
        </div>

    </div>
</body>
</html>