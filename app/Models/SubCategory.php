<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model {
    protected $table = 'sub_categories';
    protected $primaryKey = 'sub_category_id';
    protected $guarded = [];

    public function category() {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}
