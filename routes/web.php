<?php

//use Illuminate\Support\Facades\Route;
//
//Route::get('/', function () {
//    return view('welcome');
//});


use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');









Route::get('/', function () {

    $json = File::get(storage_path('app/products.json'));

    $products = json_decode($json, true);

    return view('home', compact('products'));

})->name('home');






function getProducts()
{
    $json = File::get(storage_path('app/products.json'));

    return json_decode($json, true);
}

Route::get('/', function () {

    $products = getProducts();

    return view('home', compact('products'));

})->name('home');


Route::get('/product/{id}', function ($id) {

    $products = getProducts();

    $product = collect($products)->firstWhere('id', (int)$id);

    if (!$product) {
        abort(404);
    }

    return view('product-details', compact('product'));

})->name('product.details');
