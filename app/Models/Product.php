<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'image', 'images', 'description', 'specifications', 'specifications_file', 'features_images', 'quantity', 'category_id', 'brand_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get specifications as array
     */
    public function getSpecificationsArray()
    {
        if ($this->specifications) {
            return json_decode($this->specifications, true) ?: [];
        }
        return [];
    }

    /**
     * Set specifications from array
     */
    public function setSpecificationsArray($specifications)
    {
        $this->specifications = json_encode($specifications);
    }
}
