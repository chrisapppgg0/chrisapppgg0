<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model {
    protected $table = 'product_images';

    // CORREÇÃO: Removido $primaryKey e $guarded. Adicionado $fillable explícito.
    protected $fillable = [
        'product_image',
        'image_product_id'
    ];
}
