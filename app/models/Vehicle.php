<?php

namespace App\Models;

use App\Models\Part;
use App\Models\Brand;

class Vehicle extends Model
{
	// ✅ Agrega esto al modelo
    protected $casts = [
        'years' => 'array',
    ];

    protected $hidden = ['brand_id', 'brand']; // ✅ oculta brand_id de la respuesta

    protected $appends = ['brandName']; // ✅ agrega campo virtual

    public function getBrandNameAttribute() {
        return $this->brand?->name; // ✅ accessor que expone solo el nombre
    }

	public function parts() {
		return $this->hasMany(Part::class, 'vehicle_id');
	}

	// ✅ Renombrado de "product" a "brand" y corregida la relación
	public function brand() {
		return $this->belongsTo(Brand::class, 'brand_id');
	}
}