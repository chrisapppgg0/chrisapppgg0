<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOffer extends Model {
    protected $table = 'product_offers';
    protected $primaryKey = 'offer_id';
    protected $guarded = [];
}
