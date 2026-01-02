<?php

// app/Models/Registration.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'full_name', 'phone_number', 'email', 'home_address', 'package_name', 'description'
    ];
}
