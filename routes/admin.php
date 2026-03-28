<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\FoodController;
use App\Http\Controllers\Admin\MainController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:trainer')->prefix('Trainers')->as('admin.')->group(function () {

    Route::get('index', [MainController::class, 'index'])->name('admin');
    Route::post('addTrainer', [MainController::class, 'addTrainer'])->name('addTrainer');
    Route::post('deleteTrainer/{id}', [MainController::class, 'deleteTrainer'])->name('deleteTrainer');
    Route::post('addSection', [MainController::class, 'addSection'])->name('addSection');
    Route::post('editSection/{id}', [MainController::class, 'editSection'])->name('editSection');
    Route::post('deleteSection/{id}', [MainController::class, 'deleteSection'])->name('deleteSection');

    Route::get('Courses', [CourseController::class, 'index'])->name('course');
    Route::get('Add-Courses', [CourseController::class, 'create_course'])->name('course.create');
    Route::post('Add-Courses', [CourseController::class, 'store_course']);
    Route::post('edit-Course/{id}', [CourseController::class, 'edit_course'])->name('edit_course');
    Route::post('Delete-Courses/{id}', [CourseController::class, 'delete_course'])->name('course.delete');

    Route::get('Diets', [FoodController::class, 'diets'])->name('diets');
    Route::post('addDietType', [FoodController::class, 'addDietType'])->name('diets.addType');
    Route::post('addDiet', [FoodController::class, 'addDiet'])->name('diets.add');
    Route::post('deleteDiet/{id}', [FoodController::class, 'deleteDiet'])->name('diets.delete');

    Route::get('scales', [FoodController::class, 'scales'])->name('scales');
    Route::post('addScale', [FoodController::class, 'addScale'])->name('scales.add');
    Route::post('deleteScale/{id}', [FoodController::class, 'deleteScale'])->name('scales.delete');

    Route::get('meals', [FoodController::class, 'meals'])->name('meals');
    Route::post('addMeal', [FoodController::class, 'addMeal'])->name('meals.add');
    Route::post('deleteMeal/{id}', [FoodController::class, 'deleteMeal'])->name('meals.delete');

    Route::get('ReverseExercises', [FoodController::class, 'ReverseExercises'])->name('reverse_exercises');
    Route::post('ReverseExercises', [FoodController::class, 'addReverseExercises']);
    Route::delete('ReverseExercises', [FoodController::class, 'deleteReverseExercises']);
    Route::post('deleteReverseExercise/{id}', [FoodController::class, 'deleteReverseExercise'])->name('deleteReverseExercise');

    Route::get('articles', [MainController::class, 'articles'])->name('articles');
    Route::post('articles', [MainController::class, 'addarticle']);
    Route::delete('articles', [MainController::class, 'deletearticle']);

    Route::get('customers/{id?}', [CustomerController::class, 'index'])->name('customers');
    Route::post('customers/{id?}', [CustomerController::class, 'AddCourse']);
    Route::delete('customers/{id?}', [CustomerController::class, 'deleteCourse']);

    Route::get('messages/{id?}', [CustomerController::class, 'messages'])->name('messages');
    Route::post('messages/{id}', [CustomerController::class, 'sendMessages']);

    Route::get('Surveys', [MainController::class, 'surveys'])->name('Surveys');
    Route::post('Surveys', [MainController::class, 'addKeyword'])->name('Surveys.addKeyword');
    Route::post('addSurveys', [MainController::class, 'addQs'])->name('Surveys.addQs');
    Route::post('deleteSurveys/{id}', [MainController::class, 'deleteQs'])->name('Surveys.deleteQs');
});
