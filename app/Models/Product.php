<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\FeatureSet;

class Product extends Model
{
    protected $fillable = [
        "category_id",
        "title",
        "slug",
        "price",
        "selling_price",
        "brand",
        "sku",
        "featured_ing",
        "gall_img",
        "short_details",
        "Features",
        "status",
    ];
}
