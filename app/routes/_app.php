<?php

app()->get('/', function () {
    response()->json(['ping' => 'pong']);
});

app()->get('/brands', 'BrandsController@index');

app()->get('/vehicles/{brand}', 'VehiclesController@showdBy');

app()->get('/parts/{name}', 'PartsController@showBy');