<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ChallengeController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    $user = auth()->user();
    $idString = (string)$user->id;

    
    if(substr($idString, 0, 2) == '00') {
        
        $users = \App\Models\User::whereRaw("LEFT(id, 2) != '00'")->get();
        return view('teacher.dashboard', compact('users'));
    }

    return view('student.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::prefix('teacher')->middleware(['auth'])->group(function() {

    Route::get('/edit/{user}', [TeacherController::class, 'edit'])->name('teacher.edit');
    Route::post('/update/{user}', [TeacherController::class, 'update'])->name('teacher.update');

});

Route::prefix('student')->middleware(['auth'])->group(function() {

    Route::get('/profile', [StudentController::class, 'edit'])->name('student.edit');
    Route::post('/profile', [StudentController::class, 'update'])->name('student.update');

});

Route::middleware(['auth'])->group(function () {
    Route::get('/alluser', [UserController::class, 'index'])->name('alluser');
});


Route::post('/message/send/{user}', [App\Http\Controllers\MessageController::class, 'store'])->name('message.store');


Route::get('/messages', [App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');


Route::delete('/message/{message}', [App\Http\Controllers\MessageController::class, 'destroy'])->name('message.delete');

Route::resource('message', MessageController::class)->only([
    'store', 'update', 'destroy'
]);

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');

    Route::middleware('teacher')->group(function () {
        Route::get('/assignments/create', [AssignmentController::class, 'create']);
        Route::post('/assignments/store', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::delete('/assignments/{id}', [AssignmentController::class, 'destroy']);
        Route::get('/assignments/{id}/submissions', [SubmissionController::class, 'index']);
    });

    Route::middleware('student')->group(function () {
        Route::post('/assignments/{id}/submit', [SubmissionController::class, 'store']);
    });

});


Route::get('/assignments/{assignment}/download', 
    [AssignmentController::class, 'download']
)->name('assignments.download');


Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/submissions/{submission}/download', [SubmissionController::class, 'download'])
        ->name('submissions.download');
});

Route::get('/challenges', [ChallengeController::class, 'index'])->name('challenges.index');

Route::get('/challenges/create', [ChallengeController::class, 'create'])->name('challenges.create');
Route::post('/challenges/store', [ChallengeController::class, 'store'])->name('challenges.store');

Route::get('/challenges/{id}', [ChallengeController::class, 'play'])->name('challenges.play');
Route::post('/challenges/{id}/answer', [ChallengeController::class, 'answer'])->name('challenges.answer');

Route::get('/challenges', [ChallengeController::class, 'index'])->name('challenges.index');
Route::get('/challenges/create', [ChallengeController::class, 'create'])->name('challenges.create');
Route::post('/challenges/store', [ChallengeController::class, 'store'])->name('challenges.store');

Route::get('/challenges/{id}', [ChallengeController::class, 'play'])->name('challenges.play');
Route::post('/challenges/{id}/answer', [ChallengeController::class, 'answer'])->name('challenges.answer');

Route::delete('/challenges/{id}', [App\Http\Controllers\ChallengeController::class, 'destroy'])
    ->name('challenges.destroy');
    