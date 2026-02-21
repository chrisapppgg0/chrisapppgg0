<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    protected $guarded = [];

    public function subCategory() { return $this->belongsTo(SubCategory::class, 'sub_category_id', 'sub_category_id'); }
    public function brand() { return $this->belongsTo(Brand::class, 'brand_id', 'brand_id'); }
    public function vendor() { return $this->belongsTo(VendorShop::class, 'vendor_id', 'vendor_id'); }
    public function images() { return $this->hasMany(ProductImage::class, 'image_product_id', 'product_id'); }
}
