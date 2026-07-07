<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AttendanceController;

Route::post(

    '/attendance/recognize',

    [

        AttendanceController::class,

        'recognize'

    ]

);

Route::get(

    '/attendance',

    [

        AttendanceController::class,

        'index'

    ]

);