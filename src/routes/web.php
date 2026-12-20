<?php

use Illuminate\Support\Facades\Route;
use SabbirAhmed\CompanyChat\Http\Controllers\CompanyChatController;

Route::middleware(['web'])->prefix('company-chat')->name('companychat.')->group(function () {
    Route::post('/ask', [CompanyChatController::class, 'ask'])->name('ask');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/faqs', [CompanyChatController::class, 'adminFaqs'])->name('faqs');
        Route::post('/faqs', [CompanyChatController::class, 'storeFaq'])->name('faqs.store');
        Route::put('/faqs/{faq}', [CompanyChatController::class, 'updateFaq'])->name('faqs.update');
        Route::delete('/faqs/{faq}', [CompanyChatController::class, 'destroyFaq'])->name('faqs.destroy');

        Route::get('/settings', [CompanyChatController::class, 'adminSettings'])->name('settings');
        Route::post('/settings', [CompanyChatController::class, 'updateSettings'])->name('settings.update');
    });
});
