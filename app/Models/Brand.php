<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model {
    protected $table = 'brands';

    // CORREÇÃO: Removido $primaryKey e $guarded. Adicionado $fillable explícito.
    protected $fillable = [
        'brand_name',
        'brand_image',
        'brand_slug'
    ];
}
