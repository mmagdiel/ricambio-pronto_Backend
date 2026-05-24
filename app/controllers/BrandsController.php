<?php

namespace App\Controllers;

use App\Models\Brand;

class BrandsController extends Controller
{
	public function index() {
		$brands = Brand::select('id', 'name', 'logo', 'country', 'color')->get();

		response()->json([
			'message' => 'List vehicle brands',
			'data' => $brands,
		]);
	}
}