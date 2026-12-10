
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Clearwave website routes
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'localeSessionRedirect',
        'localizationRedirect',
    ],
], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
});

// Clearwave admin language switch
Route::post('/clearwave-panel/language', function (Request $clearwaveRequest) {

    $panelChoice = $clearwaveRequest->validate([
        'language' => ['required', 'in:ar,en'],
    ]);

    $clearwaveRequest->session()->put(
        'clearwave_panel_language',
        $panelChoice['language']
    );

    return back();

})->middleware('auth')->name('clearwave.panel.language');
