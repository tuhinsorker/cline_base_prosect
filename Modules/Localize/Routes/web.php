<?php
use Illuminate\Support\Facades\Route;
use Modules\Localize\Http\Controllers\LocalizeController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['prefix' => 'localize', 'middleware' => 'auth'], function () {
    Route::name('setting.localize.')->group(function () {
        Route::controller(LocalizeController::class)->group(function () {
            Route::get('/language-list', 'languagelist')->name('languagelist');
            Route::get('/language/string-list/value/{localize}', 'languageStringValueindex')->name('languageStringValueindex');
            Route::post('/', 'languageStore')->name('store');
            Route::get('/language-string-list', 'languageStringList')->name('languagestringlist');
            Route::post('/store-lang-string', 'storelanstring')->name('storelanstring');
            Route::post('/store/langstring/value', 'lanstrvaluestore')->name('lanstrvaluestore');

            Route::get('/export-all/{localize_id}', 'exportAll')->name('export_language_values');
            Route::post('/import', 'importLanguageValues')->name('import_language_values');

            Route::delete('/language-string-list/{localize:id}', 'languageStringDestroy')->name('stringDestroy');
            Route::delete('/language-list/{localize:id}', 'languageDestroy')->name('langDestroy');
            
            Route::get('/language-value-sync/{localize:id}', 'languageValueSync')->name('langValueSync');

            Route::get('lang/{lang}', 'switchLang')->name('lang.switch');
        });
    });
});

