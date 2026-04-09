<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\OfficialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\OneDriveController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\TrainingEvidenceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/district', [DistrictController::class, 'districtView'])->name('district.view');
    Route::get('/district/{id}/details', [DistrictController::class, 'districtDetails'])->name('district.details');
    Route::post('/district/upload-confirmation', [DistrictController::class,'uploadConfirmationLetter'])->name('district.upload.confirmation');
    Route::post('/district/replace-confirmation', [DistrictController::class,'replaceConfirmationLetter'])->name('district.replace.confirmation');

    Route::get('/training-summary', [DistrictController::class,'trainingSummary'])->name('training.summary');
    
    Route::get('/coordinator/add', [CoordinatorController::class, 'addCoordinator'])->name('coordinator.add');
    Route::post('/coordinator/store', [CoordinatorController::class, 'storeCoordinator'])->name('coordinator.store');
    Route::get('/coordinator/view', [CoordinatorController::class, 'viewCoordinator'])->name('coordinator.view');
    Route::get('/coordinator/{id}/edit', [CoordinatorController::class, 'editCoordinator']);
    Route::put('/coordinator/{id}/update', [CoordinatorController::class, 'updateCoordinator'])->name('coordinator.update');
    
    Route::get('/trainer/add', [TrainerController::class, 'addTrainer'])->name('trainer.add');
    Route::post('/trainer/store', [TrainerController::class, 'storeTrainer'])->name('trainer.store');
    Route::get('/trainer/view', [TrainerController::class, 'viewTrainer'])->name('trainer.view');
    Route::get('/trainer/{id}/edit', [TrainerController::class, 'editTrainer']);
    Route::put('/trainer/{id}/update', [TrainerController::class, 'updateTrainer'])->name('trainer.update');
    
    Route::get('/officials/add', [OfficialController::class, 'addOfficial'])->name('official.add');
    Route::post('/officials/store', [OfficialController::class, 'storeOfficial'])->name('official.store');
    Route::get('/officials/view', [OfficialController::class, 'viewOfficial'])->name('official.view');
    Route::get('/officials/export', [OfficialController::class, 'exportOfficials'])->name('official.export');
    Route::get('/official/{id}/edit', [OfficialController::class, 'editOfficial']);
    Route::put('/official/{id}/update', [OfficialController::class, 'updateOfficial'])->name('official.update');
    Route::delete('/official/{id}/delete', [OfficialController::class, 'destroy'])->name('official.delete');
    Route::get('/official/import', [OfficialController::class, 'importOfficialPage'])->name('official.import.page');
    Route::post('/official/import', [OfficialController::class, 'importOfficial'])->name('official.import');

    Route::get('/officials/rating', [RatingController::class, 'ratingOfficial'])->name('officials.rating');
    Route::get('/analytics/rating/report', [RatingController::class, 'analyticsReport'])->name('analytics.report');
    Route::get('/analytics/survey/report', [RatingController::class, 'analyticsSurvey'])->name('analytics.survey');
    // Feedback Rating
    Route::get('/ratings/feedback/{official}', [RatingController::class, 'feedbackForm'])->name('ratings.feedback.form');
    Route::post('/ratings/feedback/store', [RatingController::class, 'feedbackStore'])->name('ratings.feedback.store');
    // Survey Rating
    Route::get('/ratings/survey/{official}', [RatingController::class, 'surveyForm'])->name('ratings.survey.form');
    Route::post('/ratings/survey/store', [RatingController::class, 'surveyStore'])->name('ratings.survey.store');
    
    Route::get('/upload/uploadsurvey', [FeedbackController::class, 'uploadOfficialSurvey'])->name('survey.uploadsurvey');
    Route::post('/upload/storesurvey', [FeedbackController::class, 'storeOfficialSurvey'])->name('survey.storesurvey');
    Route::get('/upload/viewsurvey', [FeedbackController::class, 'viewOfficialSurvey'])->name('survey.viewsurvey');
    Route::post('/survey/{id}/update', [FeedbackController::class, 'updateSurvey']);
    
    Route::get('/upload/uploadfeedback', [FeedbackController::class, 'uploadFeedback'])->name('feedback.uploadfeedback');
    Route::post('/upload/uploadfeedback', [FeedbackController::class, 'storeFeedback'])->name('feedback.storefeedback');
    Route::get('/upload/viewfeedback', [FeedbackController::class, 'viewFeedback'])->name('feedback.viewfeedback');
    Route::get('/district-training-date/{district}',[FeedbackController::class, 'getTrainingDateByDistrict'])->name('trainingdate');
    Route::post('/feedback/{id}/update', [FeedbackController::class, 'updateFeedback']);
    
    Route::get('/upload/uploadfeedbackvideo', [FeedbackController::class, 'uploadFeedbackVideo'])->name('feedback.uploadfeedbackvideo');
    Route::post('/upload/uploadfeedbackvideo', [FeedbackController::class, 'storeFeedbackVideo'])->name('feedback.storefeedbackvideo');
    Route::get('/upload/viewfeedbackvideo', [FeedbackController::class, 'viewFeedbackVideo'])->name('feedback.viewfeedbackvideo');
    Route::get('/feedbackvideo/{id}/edit', [FeedbackController::class, 'editFeedbackVideo'])->name('feedback.editfeedbackvideo');
    Route::post('/feedbackvideo/{id}/update', [FeedbackController::class, 'updateFeedbackVideo']);

    Route::get('/upload/uploadattendance', [AttendanceController::class, 'uploadAttendance'])->name('attendance.uploadattendance');
    Route::post('/upload/uploadattendance', [AttendanceController::class, 'storeAttendance'])->name('attendance.storeattendance');
    Route::get('/upload/viewattendance', [AttendanceController::class, 'viewAttendance'])->name('attendance.viewattendance');
    Route::post('/attendance/{id}/update', [AttendanceController::class, 'updateAttendance']);

    Route::get('/upload/uploadtrainingphoto', [TrainingEvidenceController::class, 'uploadTrainingPhoto'])->name('training_evidence.uploadtrainingphoto');
    Route::post('/upload/uploadtrainingphoto', [TrainingEvidenceController::class, 'storeTrainingPhoto'])->name('training_evidence.storetrainingphoto');
    Route::get('/upload/viewtrainingphoto', [TrainingEvidenceController::class, 'viewTrainingPhoto'])->name('training_evidence.viewtrainingphoto');
    Route::get('/upload/viewtrainingphoto/{id}/edit', [TrainingEvidenceController::class, 'editTrainingPhoto'])->name('training_evidence.edittrainingphoto');
    Route::post('/trainingphoto/{id}/update', [TrainingEvidenceController::class, 'updateTrainingPhoto']);
    
    Route::get('/upload/uploadtrainingvideo', [TrainingEvidenceController::class, 'uploadTrainingVideo'])->name('training_evidence.uploadtrainingvideo');
    Route::post('/upload/uploadtrainingvideo', [TrainingEvidenceController::class, 'storeTrainingVideo'])->name('training_evidence.storetrainingvideo');
    Route::get('/upload/viewtrainingvideo', [TrainingEvidenceController::class, 'viewTrainingVideo'])->name('training_evidence.viewtrainingvideo');
    Route::get('/upload/viewtrainingvideo/{id}/edit', [TrainingEvidenceController::class, 'editTrainingVideo'])->name('training_evidence.edittrainingvideo');
    Route::post('/trainingvideo/{id}/update', [TrainingEvidenceController::class, 'updateTrainingVideo']);

    Route::get('/upload/uploadtrainingcompletion', [TrainingEvidenceController::class, 'uploadTrainingCompletion'])->name('training_evidence.uploadtrainingcompletion');
    Route::post('/upload/uploadtrainingcompletion', [TrainingEvidenceController::class, 'storeTrainingCompletion'])->name('training_evidence.storetrainingcompletion');
    Route::get('/upload/viewtrainingcompletion', [TrainingEvidenceController::class, 'viewTrainingCompletion'])->name('training_evidence.viewtrainingcompletion');
    Route::post('/trainingcompletion/{id}/update', [TrainingEvidenceController::class, 'updateTrainingCompletion']);
    
    Route::get('/bills/upload/foodbills', [BillController::class, 'uploadFoodBills'])->name('bills.uploadfoodbills');
    Route::post('/bills/upload/foodbills', [BillController::class, 'storeFoodBills'])->name('bills.storefoodbills');
    Route::get('/bills/view/foodbills', [BillController::class, 'viewFoodBills'])->name('bills.viewfoodbills');
    Route::put('/food-bills/{id}', [BillController::class, 'updateFoodBills']);
    Route::get('/camp-expense/{id}/delete', [BillController::class, 'campExpenseDelete'])->name('camp.expense.delete');
    
    Route::get('/bills/upload/bannerbills', [BillController::class, 'uploadBannerBills'])->name('bills.uploadbannerbills');
    Route::post('/bills/upload/bannerbills', [BillController::class, 'storeBannerBills'])->name('bills.storebannerbills');
    Route::get('/bills/view/bannerbills', [BillController::class, 'viewBannerBills'])->name('bills.viewbannerbills');
    Route::put('/banner-bills/{id}', [BillController::class, 'updateBannerBills']);

    Route::post('/camp-expense/{id}/approve', [BillController::class, 'CampExpenseapprove'])->name('camp.expense.approve');
    Route::post('/camp-expense/{id}/reject', [BillController::class, 'CampExpensereject'])->name('camp.expense.reject');
    Route::post('/camp-expense/{id}/revert', [BillController::class, 'CampExpenserevert'])->name('camp.expense.revert');

    Route::get('/onedrive/login', [OneDriveController::class, 'redirectToProvider'])->name('onedrive.login');
    Route::get('/onedrive/callback', [OneDriveController::class, 'handleCallback'])->name('onedrive.callback');
    Route::get('district_{districtId}-uploads-{type}', [BillController::class, 'getTrainingUploads'])
                    ->where(['districtId' => '[0-9]+','type' => '[A-Za-z0-9_]+'
                ])->name('district.uploads.byType');
    Route::get('/preview-files', [OneDriveController::class, 'previewFiles'])->name('preview.files');

    Route::get('/official/filter', [OfficialController::class, 'filterOfficial'])->name('official.filter');
    Route::get('/coordinator/filter', [CoordinatorController::class, 'filterCoordinator'])->name('coordinator.filter');
    
});

require __DIR__.'/auth.php';
