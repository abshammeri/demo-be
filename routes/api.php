<?php

use App\Support\AppInfo;
use Illuminate\Support\Facades\Route;

Route::get('/info', fn () => AppInfo::get());
