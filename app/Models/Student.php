<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // Remove HasFactory if it causes errors
    // use HasFactory; 

    protected $fillable = ['firstname','lastname','email','username'];
}