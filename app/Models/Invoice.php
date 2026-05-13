<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'numero',
        'date_facture',
        'status',
        'total_ht',
        'total_tva',
        'total_ttc',
        'remise_pourcentage',
        'montant_remise',
        'total_ht_net',
    ];

    public function client()
    {
        return $this->belongsTo(Clients::class, 'client_id');
    }

    public function produits()
    {
        return $this->belongsToMany(Produits::class, 'invoice_produit', 'invoice_id', 'produit_id')
            ->withPivot('quantity', 'prix_unitaire', 'remise')
            ->withTimestamps();
    }
}
