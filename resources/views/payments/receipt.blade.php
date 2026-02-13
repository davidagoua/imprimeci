<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Paiement #{{ $payment->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        .logo { font-size: 24px; font-weight: bold; color: #1e3a8a; }
        .subtitle { font-size: 12px; color: #666; }
        
        .info-section { display: table; width: 100%; margin-bottom: 20px; }
        .info-col { display: table-cell; width: 50%; vertical-align: top; }
        
        .box { background: #f9fafb; padding: 15px; border-radius: 5px; border: 1px solid #eee; }
        .label { font-weight: bold; color: #555; font-size: 12px; }
        .value { margin-bottom: 5px; }
        
        .payment-details { margin-top: 30px; width: 100%; border-collapse: collapse; }
        .payment-details th { background: #eee; padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        .payment-details td { padding: 10px; border-bottom: 1px solid #eee; }
        
        .total-section { margin-top: 20px; text-align: right; }
        .total-row { font-size: 16px; margin-bottom: 5px; }
        .total-amount { font-weight: bold; font-size: 18px; color: #1e3a8a; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">IMPRIMECI</div>
        <div class="subtitle">Services d'Imprimerie Moderne</div>
        <div>Tél: +225 01 02 03 04 05 | Email: contact@imprimeci.com</div>
    </div>

    <div class="info-section">
        <div class="info-col">
            <div class="box" style="margin-right: 10px;">
                <div class="label">CLIENT</div>
                <div class="value"><strong>{{ $order->client->nom_complet }}</strong></div>
                <div class="value">{{ $order->client->telephone }}</div>
                <div class="value">{{ $order->client->email }}</div>
            </div>
        </div>
        <div class="info-col">
            <div class="box" style="margin-left: 10px;">
                <div class="label">COMMANDE</div>
                <div class="value"><strong>N° {{ $order->numero_commande }}</strong></div>
                <div class="value">Date: {{ $order->date_commande->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>

    <h3 style="margin-top: 30px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">REÇU DE PAIEMENT</h3>

    <table class="payment-details">
        <thead>
            <tr>
                <th>Description</th>
                <th>Détails</th>
                <th style="text-align: right;">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Paiement reçu le {{ $payment->date_paiement->format('d/m/Y à H:i') }}</td>
                <td>
                    Mode: {{ $payment->moyen_paiement_label }}<br>
                    @if($payment->reference)
                        Réf: {{ $payment->reference }}
                    @endif
                    <br>
                    <small>Reçu par: {{ $payment->user->name }}</small>
                </td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($payment->montant, 0, ',', ' ') }} FCFA</td>
            </tr>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">Montant Total Commande: {{ number_format($order->montant_total, 0, ',', ' ') }} FCFA</div>
        <div class="total-row">Déjà réglé (avant ce paiement): {{ number_format($order->montantPaye() - $payment->montant, 0, ',', ' ') }} FCFA</div>
        <div class="total-row">Nouveau Solde Versé: <span class="total-amount">{{ number_format($payment->montant, 0, ',', ' ') }} FCFA</span></div>
        <div class="total-row" style="margin-top: 10px; color: {{ $order->resteAPayer() > 0 ? '#dc2626' : '#16a34a' }}">
            Reste à payer: {{ number_format($order->resteAPayer(), 0, ',', ' ') }} FCFA
        </div>
    </div>

    <div class="footer">
        <p>Merci de votre confiance !</p>
        <p>Ce reçu est émis électroniquement et est valide sans signature.</p>
        <p>Généré le {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
