<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOffer extends Model {
    protected $table = 'product_offers';

    // CORREÇÃO: Removido $primaryKey e $guarded. Adicionado $fillable explícito.
    protected $fillable = [
        'hot_deal',
        'featured_product',
        'special_offer',
        'special_deal',
        'offer_product_id'
    ];
}
