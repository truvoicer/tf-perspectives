<?php

// packages/truvoicer/tf-perspectives/routes/web/perspectives.php

use Illuminate\Support\Facades\Route;
use Truvoicer\TfPerspectives\Http\Controllers\Page\PageBlockPageTypePresetController;
use Truvoicer\TfPerspectives\Http\Controllers\Page\PageBlockPageTypeConfigController;

Route::prefix('perspectives')->name('perspectives.')->group(function () {
    Route::get('/page/block/page-type/config', PageBlockPageTypeConfigController::class)->name('page.block.page-type.config');
    Route::get('/page/block/page-type/preset/{preset}', PageBlockPageTypePresetController::class)->name('page.block.page-type.preset');
});
