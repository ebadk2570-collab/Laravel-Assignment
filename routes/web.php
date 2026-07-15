<?php
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// /product -> product view return

Route::get('/product', function (){
    return view('product');
});
// /product/{id} -> product view return with id
Route::get('/product/{id}', function ($id) {
    return view('product', compact('id'));
});
// /user/profile/{username} -> username return

Route::get('/user/profile/{username}' , function ($username) {
    return $username;
});


// /category -> category view return

Route::get('/category' , function () {
    return view('category');
});