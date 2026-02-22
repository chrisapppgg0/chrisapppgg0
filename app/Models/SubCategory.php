<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // CORREÇÃO: Import da tipagem

class SubCategory extends Model {
    protected $table = 'sub_categories';

    // CORREÇÃO: Removido $primaryKey e $guarded. Adicionado $fillable explícito.
    protected $fillable = [
        'sub_category_name',
        'sub_category_image',
        'sub_category_slug',
        'category_id'
    ];

    // CORREÇÃO: Adicionada tipagem de retorno e removido o 3º parâmetro (id é assumido)
    public function category(): BelongsTo {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
