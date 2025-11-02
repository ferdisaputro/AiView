<?php

use App\Livewire\Auth\Signin;
use App\Livewire\Auth\Signup;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\Dashboard\Results\Index as ResultsIndex;
use App\Livewire\Dashboard\Settings;
use App\Livewire\Homepage\Index;
use App\Livewire\Interview\Start;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', Index::class)->name('homepage.index');

Route::get('join/{id}', Start::class)->name('interview.start');

Route::get('dashboard/', DashboardIndex::class)->name('dashboard.index');
Route::get('dashboard/setting', Settings::class)->name('dashboard.setting');
Route::get('dashboard/result', ResultsIndex::class)->name('dashboard.result');

Route::get('signin', Signin::class)->name('signin');
Route::get('signup', Signup::class)->name('signup');