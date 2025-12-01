<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    /**
    * RELASI: One to Many
    * 1 Category punya BANYAK Coffees
    * Method ini menghubungkan ke Model Coffee
    */

    public function coffees()
    {
        return $this->hasMany(Coffee::class);
    }
}
