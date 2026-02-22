<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorShop extends Model {
    protected $table = 'vendor_shop'; // Mantido pois foge do plural padrão (vendor_shops)

    // CORREÇÃO: Removido $primaryKey e $guarded. Adicionado $fillable explícito.
    protected $fillable = [
        'shop_name',
        'shop_description',
        'user_id'
    ];

    // CORREÇÃO: Adicionada tipagem de retorno e removido o 3º parâmetro
    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }
}
