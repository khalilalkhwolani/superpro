<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'abbreviation',
        'is_base_unit',
    ];

    protected $casts = [
        'is_base_unit' => 'boolean',
    ];

    // Relationships
    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function productPrices()
    {
        return $this->hasMany(ProductPrice::class);
    }
}