
<?php

use Modules\Feedback\Http\Controllers\FeedbackController;

Route::prefix('restaurants')->group(function () {
    Route::get('{subdomain}/feedbacks', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::post('{subdomain}/feedbacks', [FeedbackController::class, 'store'])->name('feedback.store');
});
