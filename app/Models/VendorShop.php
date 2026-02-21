<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorShop extends Model {
    protected $table = 'vendor_shop';
    protected $primaryKey = 'vendor_id';
    protected $guarded = [];

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
