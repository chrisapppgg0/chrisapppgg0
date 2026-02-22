<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model {
    protected $table = 'products';

    // CORREÇÃO: Mapeamento de todos os campos graváveis da tabela products
    protected $fillable = [
        'product_name', 'product_code', 'product_tags', 'product_colors',
        'product_short_description', 'product_long_description', 'product_slug',
        'product_price', 'product_thumbnail', 'product_status', 'product_quantity',
        'sub_category_id', 'brand_id', 'vendor_id'
    ];

    // CORREÇÃO: Tipagem e simplificação das chaves (assumindo id na tabela estrangeira)
    public function subCategory(): BelongsTo {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function brand(): BelongsTo {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function vendor(): BelongsTo {
        return $this->belongsTo(VendorShop::class, 'vendor_id');
    }

    public function images(): HasMany {
        // Mantido 'image_product_id' caso a FK não tenha sido renomeada na migration
        return $this->hasMany(ProductImage::class, 'image_product_id');
    }
}
