<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #334155;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
        }
        .content {
            background-color: #f8fafc;
            padding: 30px;
            border-radius: 16px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
        }
        .footer {
            margin-top: 40px;
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">GenFacture</div>
    </div>
    
    <div class="content">
        <h2>Bonjour {{ $invoice->client->nom }} {{ $invoice->client->prenom }},</h2>
        
        <p>Veuillez trouver ci-joint votre facture <strong>#{{ $invoice->numero }}</strong> d'un montant de <strong>{{ number_format($invoice->total_ttc, 2) }} DH</strong>.</p>
        
        <p>Nous vous remercions de votre confiance.</p>
        
        <p>Cordialement,<br>L'équipe GENFACTURE</p>
    </div>
    
    <div class="footer">
        Ceci est un email automatique, merci de ne pas y répondre.<br>
        © {{ date('Y') }} GENFACTURE SOLUTIONS SARL. Tous droits réservés.
    </div>
</body>
</html>
