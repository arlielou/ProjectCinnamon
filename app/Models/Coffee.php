<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coffee extends Model
{
    protected $fillable = ['name', 'description', 'price', 'category_id'];

    /**
     * RELASI: Many to One
     * BANYAK Coffees punya 1 Category
     * Method ini menghubungkan ke Model Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
