<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\QuestionController;


Route::get('/', function () {
    return view('home');
})->name('home');

Route::post('/signup' ,
[UserController::class, 'register'
])->name('signup.send_data');

Route::post('/auth' ,
[UserController::class, 'authentication'
])->name('auth');

Route::get('/logout' ,
[UserController::class, 'logout'
])->name('logout');


//untuk halaman yang hanya bisa di akses ketika belum login
//jadi jika sudah login tidak bisa mengakses login dan signup lagi
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/signup', function () {
        return view('auth.signup');
    })->name('signup');

});

Route::middleware('isUser')->prefix('/user')->name('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    //quiz
    Route::prefix('/quizs')->name('quizs.')->group(function () {
        Route::get('/index', [QuizController::class, "index"])->name('index');
        Route::get('/create', [QuizController::class, "create"])->name('create');
        Route::post('/store', [QuizController::class, "store"])->name('store');
        Route::get('/edit/{id}', [QuizController::class, 'edit' ])->name('edit');
        Route::put('/update/{id}', [QuizController::class, 'update' ])->name('update');
        Route::delete('/delete/{id}', [QuizController::class, 'destroy' ])->name('delete');
        Route::get('/export', [QuizController::class, 'export'])->name('export');
        Route::get('/trash', [QuizController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [QuizController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [QuizController::class, 'deletePermanent'])->name('delete-permanent');
    });

    //question
    Route::prefix('/questions')->name('questions.')->group(function () {
        Route::get('/index', [QuestionController::class, "index"])->name('index');
        Route::get('/create', [QuestionController::class, "create"])->name('create');
        Route::post('/store', [QuestionController::class, "store"])->name('store');
        // Route::get('/edit/{id}', [QuestionController::class, 'edit' ])->name('edit');
        Route::put('/update/{id}', [QuestionController::class, 'update' ])->name('update');
        Route::delete('/delete/{id}', [QuestionController::class, 'destroy' ])->name('delete');
        Route::get('/export', [QuestionController::class, 'export'])->name('export');
        Route::get('/trash', [QuestionController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [QuestionController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [QuestionController::class, 'deletePermanent'])->name('delete-permanent');
    });

    //discover
    Route::prefix('/discovers')->name('discovers.')->group(function () {
        Route::get('/index', [QuizController::class, 'discover'])->name('index');
        Route::get('/quiz/{id}', [QuizController::class, 'question'])->name('question');
        Route::post('/quiz/{id}/submit', [QuizController::class, 'submit'])->name('submit');
        Route::get('/result/{id}', [QuizController::class, 'result'])->name('result');
        Route::get('/export-pdf/{id}', [QuizController::class, 'exportPdf'])->name('exportPdf');
    });

});

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/results/chart', [ResultController::class, "chart"])->name('results.chart');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    //data pengguna
    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/index', [UserController::class, "index"])->name('index');
        Route::get('/create', [UserController::class, "create"])->name('create');
        Route::post('/store', [UserController::class, "store"])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit' ])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update' ])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy' ])->name('delete');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete-permanent');
    });

    //history
    Route::prefix('/historys')->name('historys.')->group(function () {
        Route::get('/index', [ResultController::class, 'index'])->name('index');
        Route::delete('/delete/{id}', [ResultController::class, 'destroy' ])->name('delete');
        Route::get('/trash', [ResultController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ResultController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ResultController::class, 'deletePermanent'])->name('delete-permanent');
    });
});
