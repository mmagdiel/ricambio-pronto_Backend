<?php

namespace App\Models;

class Part extends Model
{
	protected $hidden = ['created_at', 'updated_at'];

	public function parts() {
		return $this->hasMany(Part::class, 'vehicle_id');
	}
}