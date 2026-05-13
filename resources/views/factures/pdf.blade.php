<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture #{{ $facture->numero }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 14px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .container {
            padding: 30px;
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 50px;
        }
        .header-left {
            display: table-cell;
            width: 50%;
        }
        .header-right {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: top;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 10px;
        }
        .invoice-title {
            font-size: 36px;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
            text-transform: uppercase;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 40px;
        }
        .info-box {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .label {
            font-size: 10px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .value {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background-color: #0f172a;
            color: white;
            text-align: left;
            padding: 12px;
            font-size: 12px;
            text-transform: uppercase;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .text-right {
            text-align: right;
        }
        .totals {
            float: right;
            width: 300px;
        }
        .total-row {
            padding: 8px 12px;
            display: block;
        }
        .total-label {
            display: inline-block;
            width: 150px;
            font-weight: bold;
            color: #64748b;
        }
        .total-value {
            display: inline-block;
            width: 130px;
            text-align: right;
            font-weight: bold;
        }
        .grand-total {
            background-color: #4f46e5;
            color: white;
            padding: 15px 12px;
            margin-top: 10px;
            border-radius: 8px;
        }
        .grand-total .total-label {
            color: white;
            font-size: 18px;
        }
        .grand-total .total-value {
            font-size: 24px;
        }
        .footer {
            margin-top: 100px;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="company-name">GENFACTURE</div>
                <div>GENFACTURE SOLUTIONS SARL</div>
                <div>Technopark, Boulevard Dammam</div>
                <div>Casablanca, 20150, Maroc</div>
                <div>ICE: 001548796000054</div>
            </div>
            <div class="header-right">
                <h1 class="invoice-title">Facture</h1>
                <div style="margin-top: 10px;">
                    <div class="label">Référence</div>
                    <div class="value">#{{ $facture->numero }}</div>
                </div>
                <div style="margin-top: 10px;">
                    <div class="label">Date d'émission</div>
                    <div class="value">{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <div class="label">Destinataire</div>
                <div class="value">{{ $facture->client->nom }} {{ $facture->client->prenom }}</div>
                <div>{{ $facture->client->adresse }}</div>
                <div>{{ $facture->client->email }}</div>
                <div>{{ $facture->client->telephone }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th class="text-right" style="width: 60px;">Qté</th>
                    <th class="text-right" style="width: 100px;">Prix Unit.</th>
                    <th class="text-right" style="width: 80px;">Remise</th>
                    <th class="text-right" style="width: 110px;">Total Net HT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($facture->produits as $produit)
                <tr>
                    <td>
                        <strong>{{ $produit->nom }}</strong><br>
                        <small style="color: #64748b;">{{ $produit->description }}</small>
                    </td>
                    <td class="text-right">{{ $produit->pivot->quantity }}</td>
                    <td class="text-right">{{ number_format($produit->pivot->prix_unitaire, 2) }} DH</td>
                    <td class="text-right">
                        @if($produit->pivot->remise > 0)
                            -{{ number_format($produit->pivot->remise, 0) }}%
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @php
                            $rowBrut = $produit->pivot->quantity * $produit->pivot->prix_unitaire;
                            $rowNet = $rowBrut * (1 - ($produit->pivot->remise ?? 0) / 100);
                        @endphp
                        {{ number_format($rowNet, 2) }} DH
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="total-row">
                <span class="total-label">Total Brut</span>
                <span class="total-value">{{ number_format($facture->total_ht, 2) }} DH</span>
            </div>
            @if($facture->montant_remise > 0)
            <div class="total-row" style="color: #e11d48;">
                <span class="total-label">Total Remises</span>
                <span class="total-value">-{{ number_format($facture->montant_remise, 2) }} DH</span>
            </div>
            <div class="total-row">
                <span class="total-label">Total HT Net</span>
                <span class="total-value">{{ number_format($facture->total_ht_net, 2) }} DH</span>
            </div>
            @endif
            <div class="total-row">
                <span class="total-label">TVA (20%)</span>
                <span class="total-value">{{ number_format($facture->total_tva, 2) }} DH</span>
            </div>
            <div class="grand-total">
                <span class="total-label">Net à Payer</span>
                <span class="total-value">{{ number_format($facture->total_ttc, 2) }} DH</span>
            </div>
        </div>

        <div style="clear: both;"></div>

        <div class="footer">
            <p><strong>Conditions de règlement :</strong></p>
            <p>Le paiement doit être effectué dans un délai de 30 jours à compter de la date d'émission. Pénalités de retard : 10% du montant total par mois de retard commencé. Virement bancaire : BMCE BANK - RIB 007 780 0012345678901234 56.</p>
        </div>
    </div>
</body>
</html>
