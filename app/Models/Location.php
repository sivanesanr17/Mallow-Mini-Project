<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     * 
     * Currently, this model holds only Tamil Nadu districts (Using Seeder).
     * In the future, it can be scaled to include detailed boarding and drop points.
     */
    protected $fillable = ['state', 'name'];
}
