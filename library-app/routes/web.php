<?php
    use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        return view('admin.books'); // Ye hamara banaya hua page dikhaye ga
    });