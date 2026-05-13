<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produits extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'prix',
        'quantite',
        'description',
    ];

    public function invoices()
    {
        return $this->belongsToMany(Invoice::class, 'invoice_produit', 'produit_id', 'invoice_id')
            ->withPivot('quantity', 'prix_unitaire')
            ->withTimestamps();
    }
}
