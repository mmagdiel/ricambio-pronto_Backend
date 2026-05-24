<?php

namespace App\Controllers;

use App\Models\Vehicle;

class VehiclesController extends Controller
{
	public function showdBy($brand) {
	$vehicles = Vehicle::select("id", "brand_id", "model", "years", "engine", "type")
		->with('brand:id,name')
		->whereHas('brand', function($query) use ($brand) {
			$query->where('name', $brand); // o el campo que tenga Brand
		})->get();

	if ($vehicles->isEmpty()) return response()->exit([
		'message' => 'Validation error', 
		'data' => 'Required field constraints not satisfied'
	], 400);

	return response()->json([
			'message' => 'List brands vehicles',
			'data' => $vehicles,
		], 200);
	}
}