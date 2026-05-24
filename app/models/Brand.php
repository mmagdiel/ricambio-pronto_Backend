<?php

namespace App\Models;

class Brand extends Model
{
	// ✅ Correcto: belongsTo porque vehicles tiene brand_id
	public function brand() {
		return $this->belongsTo(Brand::class, 'brand_id');
	}
}