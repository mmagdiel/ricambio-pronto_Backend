<?php

namespace App\Controllers;

use App\Models\Part;
use App\Models\Vehicle;

class PartsController extends Controller // , 'products', 'brandName',
{
	public function showBy($name) {
		$vehicles = Vehicle::select('id', 'model', 'years', 'engine', 'type', 'brand_id')
			->where('model', $name)
            ->with('parts') // ✅ carga las parts relacionadas
            ->with('brand')
			->get();

		if ($vehicles->isEmpty()) return response()->exit([
			'message' => 'Validation error', 
			'data' => 'Required field constraints not satisfied'
		], 400);

		response()->json([
			'message' => 'List brands vehicles',
			'data' => [ 'vehicles' => $vehicles ],
		], 200);
	}
}