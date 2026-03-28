<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\TestAiController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('Courses', [CourseController::class, 'index'])->name('courses');
Route::get('Courses/{id}', [CourseController::class, 'course'])->name('course_details');

Route::get('Articles', [HomeController::class, 'articles'])->name('articles');
Route::get('Articles/{name}', [HomeController::class, 'article'])->name('article');

Route::middleware('auth:web', 'verified')->group(
    function () {
        Route::get('Courses/{id}/Exercises/{e_id?}', [CourseController::class, 'exercises'])->name('exercises');

        Route::get('Diets', [FoodController::class, 'diets'])->name('diets');
        Route::get('addDietToFav/{id}/{fav?}', [FoodController::class, 'addDietToFav'])->name('addDietToFav');
        Route::get('Make-Your-Meal', [FoodController::class, 'meal'])->name('meal');
        Route::post('addCustomerMeal', [FoodController::class, 'addCustomerMeal'])->name('addCustomerMeal');
        Route::delete('deleteCustomerMeal/{id}', [FoodController::class, 'deleteCustomerMeal'])->name('deleteCustomerMeal');

        Route::get('Reverse-Exercises', [FoodController::class, 'reverse_exercises'])->name('reverse_exercises');

        Route::get('User-Profile', [CustomerController::class, 'profile'])->name('profile');
        Route::post('User-Profile/remove-diet/{id}', [CustomerController::class, 'remove_diet'])->name('remove_diet');
        Route::post('User-Profile', [CustomerController::class, 'update_profile']);
        Route::get('User-Profile/Messages/{id}', [CustomerController::class, 'messages'])->name('profile.messages');
        Route::post('User-Profile/Messages/{id}', [CustomerController::class, 'send_messages']);

        Route::get('Poll', [SurveyController::class, 'index'])->name('poll');
        Route::post('Poll', [SurveyController::class, 'submit']);

        // Route::get('evaluateModel', [TestAiController::class, 'evaluateModel']);
    }
);

include('admin.php');

Route::get('register', [RegisteredUserController::class, 'create'])
    ->name('register')->middleware(['guest', 'guest:trainer']);
Route::post('register', [RegisteredUserController::class, 'store'])->middleware(['guest', 'guest:trainer']);
Route::get('login', [AuthenticatedSessionController::class, 'create'])
    ->name('login')->middleware(['guest', 'guest:trainer']);
Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware(['guest', 'guest:trainer']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});
