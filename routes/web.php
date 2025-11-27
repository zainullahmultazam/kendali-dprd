<?php

use Illuminate\Support\Facades\Route;

// Arahkan halaman utama (/) ke panel admin
Route::redirect('/', '/admin');
