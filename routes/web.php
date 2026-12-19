<?php

use Illuminate\Support\Facades\Route;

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

Route::resource('/', 'HomeController');
Route::get('/','HomeController@index');
Route::get('/blog','HomeController@blog');
Route::get('/about','HomeController@about');
Route::get('/contact','HomeController@contact');
Route::get('/kategori','HomeController@kategori');
Route::get('/iklan','HomeController@iklan');
Route::get('/produk','HomeController@produk');
Route::get('/toko','HomeController@toko');
Route::get('/barang_v','HomeController@barang_v');
Route::post('/tambah_kritik', 'HomeController@tambah_kritik');
Route::get('/blog_v/{Blog}', 'HomeController@blog_v');
Route::get('/kategori/{Category}', 'HomeController@kategori_v');
Route::get('/toko/{Store}', 'HomeController@toko_v');
Route::get('/barang_v/{Item}/{Store}', 'HomeController@barang_v');
Route::get('/cari/', 'HomeController@cari')->name('cari');


Route::group(['middleware' => 'auth'], function () {

	//Admin	
	Route::get('/admin','AdminController@index');
	Route::get('/admin/barang/','AdminController@barang');
	Route::get('/admin/configuration/','AdminController@configuration');
	Route::get('/admin/iklan/','AdminController@iklan');
	Route::get('/admin/kategori/','AdminController@kategori');
	Route::get('/admin/kritik/','AdminController@kritik');
	Route::get('/admin/kritik_medayu/','AdminController@kritik_medayu');
	Route::get('/admin/tanya/','AdminController@tanya');
	Route::get('/admin/toko/','AdminController@toko');
	Route::get('/admin/blog/','AdminController@blog');
	Route::get('/admin/about/', 'AdminController@about');
	Route::get('/admin/slider/', 'AdminController@slider');

	/* Barang */
	Route::post('/admin/tambah_barang', 'AdminController@tambah_barang');
	Route::get('/admin/t_barang', 'AdminController@t_barang');
	Route::get('/admin/{Item}/e_barang', 'AdminController@e_barang');
	ROUTE::patch('/admin/barang_e/', 'AdminController@barang_e');
	ROUTE::delete('/admin/h_barang', 'AdminController@h_barang');

	/* Blog */ 
	Route::post('/admin/tambah_blog', 'AdminController@tambah_blog');
	Route::get('/admin/t_blog', 'AdminController@t_blog');
	Route::get('/admin/{Blog}/e_blog', 'AdminController@e_blog');
	ROUTE::patch('/admin/blog_e/', 'AdminController@blog_e');
	ROUTE::delete('/admin/h_blog', 'AdminController@h_blog');

	/* Config */
	Route::post('/admin/tambah_config', 'AdminController@tambah_config');
	Route::get('/admin/t_config', 'AdminController@t_config');
	Route::get('/admin/{Configuration}/e_config', 'AdminController@e_config');
	ROUTE::patch('/admin/config_e/', 'AdminController@config_e');
	ROUTE::delete('/admin/h_config', 'AdminController@h_config');

	/* Iklan */
	Route::post('/admin/tambah_iklan', 'AdminController@tambah_iklan');
	Route::get('/admin/t_iklan', 'AdminController@t_iklan');
	Route::get('/admin/{Store}/e_iklan', 'AdminController@e_iklan');
	ROUTE::patch('/admin/iklan_e/', 'AdminController@iklan_e');
	ROUTE::patch('/admin/h_iklan', 'AdminController@h_iklan');

	/* Kategori */
	Route::post('/admin/tambah_kategori', 'AdminController@tambah_kategori');
	Route::get('/admin/t_kategori', 'AdminController@t_kategori');
	Route::get('/admin/{Category}/e_kategori', 'AdminController@e_kategori');
	ROUTE::patch('/admin/kategori_e/', 'AdminController@kategori_e');
	ROUTE::delete('/admin/h_kategori', 'AdminController@h_kategori');

	/* Tanya */
	Route::post('/admin/tambah_tanya', 'AdminController@tambah_tanya');
	Route::get('/admin/t_tanya', 'AdminController@t_tanya');
	Route::get('/admin/{Asked}/e_tanya', 'AdminController@e_tanya');
	ROUTE::patch('/admin/tanya_e/', 'AdminController@tanya_e');
	ROUTE::delete('/admin/h_tanya', 'AdminController@h_tanya');

	/* Toko */
	Route::post('/admin/tambah_toko', 'AdminController@tambah_toko');
	Route::get('/admin/t_toko', 'AdminController@t_toko');
	Route::get('/admin/{Store}/e_toko', 'AdminController@e_toko');
	ROUTE::patch('/admin/toko_e/', 'AdminController@toko_e');
	ROUTE::delete('/admin/h_toko', 'AdminController@h_toko');

	/* About */
	Route::post('/admin/tambah_about', 'AdminController@tambah_about');
	Route::get('/admin/t_about', 'AdminController@t_about');
	Route::get('/admin/{About}/e_about', 'AdminController@e_about');
	ROUTE::patch('/admin/about_e/', 'AdminController@about_e');
	ROUTE::delete('/admin/h_about', 'AdminController@h_about');


	/* Kritik */
	ROUTE::delete('/admin/h_kritik', 'AdminController@h_kritik');
	ROUTE::delete('/admin/h_kritik_medayu', 'AdminController@h_kritik_medayu');


	/* slider */
	Route::post('/admin/tambah_slider', 'AdminController@tambah_slider');
	Route::get('/admin/t_slider', 'AdminController@t_slider');
	Route::get('/admin/{Slider}/e_slider', 'AdminController@e_slider');
	ROUTE::patch('/admin/slider_e/', 'AdminController@slider_e');
	ROUTE::delete('/admin/h_slider', 'AdminController@h_slider');
});

Auth::routes();
