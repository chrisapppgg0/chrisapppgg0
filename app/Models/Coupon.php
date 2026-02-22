<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Coupon extends Model {
    protected $table = 'coupons';

    // CORREÇÃO: Removido $primaryKey e $guarded. Adicionado $fillable explícito.
    protected $fillable = [
        'coupon_code',
        'discount_amount',
        'expiration_date',
        'coupon_status',
        'vendor_id'
    ];

    // CORREÇÃO: Relação adicionada para ligar o cupom à loja vendedora
    public function vendor(): BelongsTo {
        return $this->belongsTo(VendorShop::class, 'vendor_id');
    }
}
