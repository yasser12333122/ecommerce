<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Check;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\orderController;
use Illuminate\Support\Facades\Route;
//general route
Route::get('/', [MainController::class, 'homepage'])->name('homepage');
Route::get('/product/{id}', [ProductController::class, 'productpage'])->name('singleproductpage');
Route::get('/cart/page', [CartController::class, 'cartpage'])->name('cartpage');
Route::post('/cart/page/{id}', [CartController::class, 'addproducttocart'])->name('addproducttocart');
Route::post('/cart/product/{id}', [CartController::class, 'removeproductfromcart'])->name('removeproductfromcart');
Route::get('/checkoutpage', [CheckoutController::class, 'checkout'])->name('checkout');
Route::post('/checkoutproduct', [CheckoutController::class, 'checkoutproduct'])->name('checkoutproduct');






Route::get('/clear-cart', function() {
    session()->forget('cart');
    return 'Cart cleared!';
});



//guest routes
Route::middleware('guest')->group(function(){
Route::get('/login', [AuthController::class, 'loginpage'])->name('login');
Route::get('/register', [AuthController::class, 'registerpage'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');


});


//authenticated user routes
Route::middleware('auth')->group(function(){
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');



});
Route::middleware(['auth','admin'])->group(function(){
Route::get('/admin/home', [AdminController::class, 'HomeAdminPage'])->name("adminpanel");
Route::get('/admin/users', [AdminController::class, 'adminuserspage'])->name("users");
Route::get('/admin/user/{user}/delete', [AdminController::class, 'deleteuser']);
Route::get('/admin/user/{user}/makeadmin',[AdminController::class, 'makeauseradmin']);
Route::post('/admin/category', [categoryController::class, 'addCat'])->name('addcategory');
Route::get('/admin/category/page',[categoryController::class, 'addcategorypage'])->name('addcategorypage');
Route::get('/admin/product/page',[ProductController::class, 'addproductpage'])->name('addproductpage');
Route::post('/admin/product', [ProductController::class, 'addproduct'])->name('addproduct');
Route::get('/admin/Allproduct/page',[ProductController::class, 'showproducts'])->name('showproductspage');
Route::get('admin/product/{id}/editpage',[ProductController::class, 'editproductpage'])->name('editproductpage');
Route::post('/admin/updateProduct/{id}', [ProductController::class, 'updateproduct'])->name('addeditedProduct');
Route::get('/admin/product/delete/{id}', [ProductController::class, 'deleteproduct'])->name('deleteproduct');
Route::get('/admin/Allcategories/page',[categoryController::class, 'showcategories'])->name('showcategories');
Route::get('/admin/category/delete/{id}', [categoryController::class, 'deletecategory'])->name('deletecategorypage');
Route::get('/admin/Allorders/page', [orderController::class, 'showorders'])->name('showorders');
Route::post('/orders/{order}/check', [OrderController::class, 'check'])->name('orders.check');







});



