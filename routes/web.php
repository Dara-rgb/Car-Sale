<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CompanyController;
use App\Models\Post;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});
Route::get('general',function () {
    return view('cars.general');
});*/

/*Route::get('/general', function () {
    $cars = Post::orderBy('id', 'DESC')->get();
    return view('cars.general', compact('cars'));
})->name('cars.general');*/

//Route::get('/general', [CompanyController::class, 'general'])->name('cars.general');
Route::get('/search',function () {
    return view('cars.search');
});

Route::get('/index', [PostController::class, 'index'])->name('cars.index');
Route::get('/{id}/picture', [PostController::class, 'picture'])->name('cars.picture');

Route::get('/index-see-more', [PostController::class, 'index_see_more'])->name('cars.index-see-more');
Route::get('/{id}/picture-see-more', [PostController::class, 'picture_see_more'])->name('cars.picture-see-more');

Route::get('/search', [PostController::class, 'search'])->name('cars.search');
Route::get('/{ids}/search-picture', [PostController::class, 'search_picture'])->name('cars.search-picture');

Route::get('/{iD}/banner', [PostController::class, 'banner'])->name('cars.banner');
Route::get('/{id}/{iD}/banner-picture', [PostController::class, 'banner_picture'])->name('cars.banner-picture');

Route::get('/{ID}/brand', [PostController::class, 'brand'])->name('cars.brand');
Route::get('/{id}/{ID}/brand-picture', [PostController::class, 'brand_picture'])->name('cars.brand-picture');

Route::get('/{ID}/brand-see-more', [PostController::class, 'brand_see_more'])->name('cars.brand-see-more');
Route::get('/{id}/{ID}/brand-picture-see-more', [PostController::class, 'brand_picture_see_more'])->name('cars.brand-picture-see-more');

Route::get('/{Id}/{ID}/category', [PostController::class, 'category'])->name('cars.category');
Route::get('/{id}/{Id}/{ID}/category-picture', [PostController::class, 'category_picture'])->name('cars.category-picture');

Route::get('/{Id}/{ID}/category-see-more', [PostController::class, 'category_see_more'])->name('cars.category-see-more');
Route::get('/{id}/{Id}/{ID}/category-picture-see-more', [PostController::class, 'category_picture_see_more'])->name('cars.category-picture-see-more');

//Tax-paper-car
Route::get('/tax-paper-car', [PostController::class, 'tax_paper_car'])->name('cars.tax-paper-car');
Route::get('/{id}/tax-paper-car-picture', [PostController::class, 'tax_paper_car_picture'])->name('cars.tax-paper-car-picture');

Route::get('/tax-paper-car-see-more', [PostController::class, 'tax_paper_car_see_more'])->name('cars.tax-paper-car-see-more');
Route::get('/{id}/tax-paper-car-picture-see-more', [PostController::class, 'tax_paper_car_picture_see_more'])->name('cars.tax-paper-car-picture-see-more');

Route::get('/tax-paper-car-search', [PostController::class, 'tax_paper_car_search'])->name('cars.tax-paper-car-search');
Route::get('/{ids}/tax-paper-car-search-picture', [PostController::class, 'tax_paper_car_search_picture'])->name('cars.tax-paper-car-search-picture');

Route::get('/{iD}/tax-paper-car-banner', [PostController::class, 'tax_paper_car_banner'])->name('cars.tax-paper-car-banner');
Route::get('/{id}/{iD}/tax-paper-car-banner-picture', [PostController::class, 'tax_paper_car_banner_picture'])->name('cars.tax-paper-car-banner-picture');

Route::get('/{ID}/tax-paper-car-brand', [PostController::class, 'tax_paper_car_brand'])->name('cars.tax-paper-car-brand');
Route::get('/{id}/{ID}/tax-paper-car-brand-picture', [PostController::class, 'tax_paper_car_brand_picture'])->name('cars.tax-paper-car-brand-picture');

Route::get('/{ID}/tax-paper-car-brand-see-more', [PostController::class, 'tax_paper_car_brand_see_more'])->name('cars.tax-paper-car-brand-see-more');
Route::get('/{id}/{ID}/tax-paper-car-brand-picture-see-more', [PostController::class, 'tax_paper_car_brand_picture_see_more'])->name('cars.tax-paper-car-brand-picture-see-more');

Route::get('/{Id}/{ID}/tax-paper-car-category', [PostController::class, 'tax_paper_car_category'])->name('cars.tax-paper-car-category');
Route::get('/{id}/{Id}/{ID}/tax-paper-car-category-picture', [PostController::class, 'tax_paper_car_category_picture'])->name('cars.tax-paper-car-category-picture');

Route::get('/{Id}/{ID}/tax-paper-car-category-see-more', [PostController::class, 'tax_paper_car_category_see_more'])->name('cars.tax-paper-car-category-see-more');
Route::get('/{id}/{Id}/{ID}/tax-paper-car-category-picture-see-more', [PostController::class, 'tax_paper_car_category_picture_see_more'])->name('cars.tax-paper-car-category-picture-see-more');

//License-plate-car
Route::get('/license-plate-car', [PostController::class, 'license_plate_car'])->name('cars.license-plate-car');
Route::get('/{id}/license-plate-car-picture', [PostController::class, 'license_plate_car_picture'])->name('cars.license-plate-car-picture');

Route::get('/license-plate-car-see-more', [PostController::class, 'license_plate_car_see_more'])->name('cars.license-plate-car-see-more');
Route::get('/{id}/license-plate-car-picture-see-more', [PostController::class, 'license_plate_car_picture_see_more'])->name('cars.license-plate-car-picture-see-more');

Route::get('/license-plate-car-search', [PostController::class, 'license_plate_car_search'])->name('cars.license-plate-car-search');
Route::get('/{ids}/license-plate-car-search-picture', [PostController::class, 'license_plate_car_search_picture'])->name('cars.license-plate-car-search-picture');

Route::get('/{iD}/license-plate-car-banner', [PostController::class, 'license_plate_car_banner'])->name('cars.license-plate-car-banner');
Route::get('/{id}/{iD}/license-plate-car-banner-picture', [PostController::class, 'license_plate_car_banner_picture'])->name('cars.license-plate-car-banner-picture');

Route::get('/{ID}/license-plate-car-brand', [PostController::class, 'license_plate_car_brand'])->name('cars.license-plate-car-brand');
Route::get('/{id}/{ID}/license-plate-car-brand-picture', [PostController::class, 'license_plate_car_brand_picture'])->name('cars.license-plate-car-brand-picture');

Route::get('/{ID}/license-plate-car-brand-see-more', [PostController::class, 'license_plate_car_brand_see_more'])->name('cars.license-plate-car-brand-see-more');
Route::get('/{id}/{ID}/license-plate-car-brand-picture-see-more', [PostController::class, 'license_plate_car_brand_picture_see_more'])->name('cars.license-plate-car-brand-picture-see-more');

Route::get('/{Id}/{ID}/license-plate-car-category', [PostController::class, 'license_plate_car_category'])->name('cars.license-plate-car-category');
Route::get('/{id}/{Id}/{ID}/license-plate-car-category-picture', [PostController::class, 'license_plate_car_category_picture'])->name('cars.license-plate-car-category-picture');

Route::get('/{Id}/{ID}/license-plate-car-category-see-more', [PostController::class, 'license_plate_car_category_see_more'])->name('cars.license-plate-car-category-see-more');
Route::get('/{id}/{Id}/{ID}/license-plate-car-category-picture-see-more', [PostController::class, 'license_plate_car_category_picture_see_more'])->name('cars.license-plate-car-category-picture-see-more');

//Accessory
Route::get('/accessory', [PostController::class, 'accessory'])->name('cars.accessory');
Route::get('/{id}/accessory-picture', [PostController::class, 'accessory_picture'])->name('cars.accessory-picture');

Route::get('/accessory-search', [PostController::class, 'accessory_search'])->name('cars.accessory-search');
Route::get('/{ids}/accessory-search-picture', [PostController::class, 'accessory_search_picture'])->name('cars.accessory-search-picture');



















Route::get('/see-more-than', [PostController::class, 'see_more_than'])->name('cars.see-more-than');
Route::get('/{id}/see-more-than-brand', [PostController::class, 'see_more_than_brand'])->name('cars.see-more-than-brand');



Route::get('/tax-paper-car', [PostController::class, 'tax_paper_car'])->name('cars.tax-paper-car');
Route::get('/car-license-plate', [PostController::class, 'car_license_plate'])->name('cars.car-license-plate');


Route::get('/{id}/see-more-tax-paper', [PostController::class, 'see_more_tax_paper'])->name('cars.see-more-tax-paper');
Route::get('/{id}/see-more-license-plate', [PostController::class, 'see_more_license_plate'])->name('cars.see-more-license-plate');



