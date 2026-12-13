<?php

use Illuminate\Support\Facades\Route;
use Modules\Setting\Http\Controllers\ApplicationController;
use Modules\Setting\Http\Controllers\BackupController;
use Modules\Setting\Http\Controllers\CountryController;
use Modules\Setting\Http\Controllers\CurrencyController;
use Modules\Setting\Http\Controllers\MailController;
use Modules\Setting\Http\Controllers\SettingController;
use Modules\Setting\Http\Controllers\SmsController;

Route::middleware(['web', 'auth'])->group(function () {

    Route::get('/settings', [SettingController::class, 'settings'])->name('settings');
    Route::get('/applications', [ApplicationController::class, 'application'])->name('applications.application');
    Route::post('/applications/{id:id}', [ApplicationController::class, 'update'])->name('applications.update');

    // Each resource only lists the actions its controller has
    Route::resource('currencies', CurrencyController::class)->except(['show']);
    Route::resource('mails', MailController::class)->only(['index', 'store']);
    Route::resource('sms', SmsController::class)->only(['index', 'store']);
    Route::resource('countries', CountryController::class)->except(['create']);

    // Settings -> Database Backup ({name} is a backup file name; the controller checks it is one)
    Route::prefix('database-backup')->as('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::post('/', [BackupController::class, 'store'])->name('store')->middleware('throttle:6,1');
        Route::get('/{name}/download', [BackupController::class, 'download'])->name('download')->where('name', '[A-Za-z0-9_.-]+');
        Route::delete('/{name}', [BackupController::class, 'destroy'])->name('delete')->where('name', '[A-Za-z0-9_.-]+');
    });

    Route::get('/activity-log', [SettingController::class, 'activityLog'])->name('activity_log');
    Route::delete('/activity-log-destroy/{id:id}', [SettingController::class, 'activityLogDestroy'])->name('activity_log_destroy');
    Route::delete('/multiple-activity-log-destroy', [SettingController::class, 'multipleDeleteActivityLog'])->name('multiple_delete_activity_log');
});
