<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


// Cart model represents a shopping cart item in the database
class Cart extends Model
{   //These functions allow connection of user and product tables contents
    //Allowing for their data to be accessed through the cart model
    // Defines a relationship: each cart item belongs to one user
    public function user() {
        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }
    // Defines a relationship: each cart item is for one product
    public function product() {
        return $this->hasOne('App\Models\Product', 'id', 'product_id');
    }
}
