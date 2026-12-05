<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CowController;
use App\Http\Controllers\CowOnboardingController;
use App\Http\Controllers\CowPhotoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeightRecordController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::view('/docs', 'docs.index')->name('docs.index');
    Route::view('/docs/cow-age', 'docs.cow-age')->name('docs.cow-age');
    Route::view('/docs/cow-weight', 'docs.cow-weight')->name('docs.cow-weight');
    Route::get('/docs/cow-deworming', [DocsController::class, 'deworming'])->name('docs.cow-deworming');
    Route::view('/docs/cow-liver-zinc', 'docs.cow-liver-zinc')->name('docs.cow-liver-zinc');
    Route::view('/docs/cow-vaccination', 'docs.cow-vaccination')->name('docs.cow-vaccination');
    Route::view('/docs/treatment', 'docs.treatment.index')->name('docs.treatment');
    Route::view('/docs/treatment/fmd', 'docs.treatment.fmd')->name('docs.treatment-fmd');
    Route::view('/docs/treatment/fever', 'docs.treatment.fever')->name('docs.treatment-fever');
    Route::view('/docs/treatment/cold', 'docs.treatment.cold')->name('docs.treatment-cold');
    Route::view('/docs/treatment/diarrhea', 'docs.treatment.diarrhea')->name('docs.treatment-diarrhea');
    Route::view('/docs/treatment/bloat', 'docs.treatment.bloat')->name('docs.treatment-bloat');
    Route::view('/docs/treatment/mastitis', 'docs.treatment.mastitis')->name('docs.treatment-mastitis');
    Route::view('/docs/cow-care', 'docs.cow-care')->name('docs.cow-care');
    Route::view('/docs/cow-dry-period', 'docs.cow-dry-period')->name('docs.cow-dry-period');
    Route::view('/docs/cow-concentrate', 'docs.cow-concentrate')->name('docs.cow-concentrate');
    Route::view('/docs/cow-feed', 'docs.cow-feed')->name('docs.cow-feed');
    Route::view('/docs/farm-flies', 'docs.farm-flies')->name('docs.farm-flies');
    Route::view('/docs/dairy-farm', 'docs.dairy-farm')->name('docs.dairy-farm');
    Route::view('/docs/farm-biosecurity', 'docs.farm-biosecurity')->name('docs.farm-biosecurity');

    Route::resource('cows', CowController::class);
    Route::post('cows/{cow}/photo', [CowPhotoController::class, 'store'])->name('cows.photo.store');
    Route::delete('cows/{cow}/photo', [CowPhotoController::class, 'destroy'])->name('cows.photo.destroy');
    Route::post('cows/{cow}/onboarding', CowOnboardingController::class)->name('cows.onboarding');
    Route::post('cows/{cow}/health', [HealthRecordController::class, 'store'])->name('cows.health.store');
    Route::delete('cows/{cow}/health/{record}', [HealthRecordController::class, 'destroy'])->name('cows.health.destroy');
    Route::post('cows/{cow}/weights', [WeightRecordController::class, 'store'])->name('cows.weights.store');
    Route::delete('cows/{cow}/weights/{record}', [WeightRecordController::class, 'destroy'])->name('cows.weights.destroy');

    Route::resource('transactions', TransactionController::class)->except('show');
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('accounts', AccountController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'summary'])->name('summary');
        Route::get('/categories', [ReportController::class, 'categories'])->name('categories');
        Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
        Route::get('/ledger', [ReportController::class, 'ledger'])->name('ledger');
    });

    Route::resource('users', UserController::class)->except('show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
