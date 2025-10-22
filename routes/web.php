<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('home');
});
Route::get('/home', 'HomeController@index')->name('home');

Auth::routes();

Route::get('/customers', 'customersController@index');
Route::get('/customers/add', 'customersController@add');
Route::get('/customers/{customer}', 'customersController@show');
Route::post('/customers/{customer}', 'customersController@patch');
Route::post('/customers', 'customersController@store');
Route::get('/customers/delete/{customer}', 'customersController@delete');

Route::get('/products', 'ProductsController@index');
Route::get('/products/add', 'ProductsController@add');
Route::get('/products/{product}', 'ProductsController@show');
Route::post('/products/{product}', 'ProductsController@patch');
Route::post('/products', 'ProductsController@store');
Route::get('/products/delete/{product}', 'ProductsController@delete');

Route::get('/offers', 'OffersController@index');
Route::get('/offers/add', 'OffersController@add');
Route::get('/offers/add/{customer}', 'OffersController@add');
Route::get('/offers/{slug}', 'OffersController@show');
Route::get('/offers/bill/{id}', 'OffersController@bill');
Route::post('/offers/{offer}', 'OffersController@patch');
Route::post('/offers', 'OffersController@store');
Route::get('/offers/delete/{offer}', 'OffersController@delete');

Route::get('/bills', 'BillsController@index');
Route::get('/bills/{id}', 'BillsController@show');
Route::get('/bills/delete/{id}', 'BillsController@cancel');
