<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TwoFactorCodeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use Opcodes\LogViewer\Facades\LogViewer;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\HeadTeacherController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\SelfEvaluationController;
use App\Http\Controllers\MasterlistController;
use App\Http\controllers\BulletinController;
use App\Http\Controllers\Api\StudentApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FacultyEvaluationApiFetcherController;
use Illuminate\Support\Facades\DB;


Route::get('/', function () {
    return redirect('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'two.factor' ])
    ->name('dashboard');

    
Route::get('/announcement', function () {
    return view('announcement');
})->middleware(['auth', 'verified'])->name('announcement');

Route::get('/faculty', function () {
    return view('faculty');
})->middleware(['auth', 'verified'])->name('faculty');

Route::get('/schedule', function () {
    return view('schedule');
})->middleware(['auth', 'verified'])->name('schedule');

Route::get('/student', function () {
    return view('student');
})->middleware(['auth', 'verified'])->name('student');

Route::get('/masterlist', function () {
    return view('masterlist');
})->middleware(['auth', 'verified'])->name('masterlist');

Route::get('/attendance', function () {
    return view('attendance');
})->middleware(['auth', 'verified'])->name('attendance');

Route::get('/activity', function () {
    return view('activity');
})->middleware(['auth', 'verified'])->name('activity');


Route::middleware(['auth'])->group(function () {
    Route::get('/evaluation', [EvaluationController::class, 'create'])->name('evaluation');
    Route::post('/evaluation', [EvaluationController::class, 'store'])->name('evaluation.store');
    Route::get('/evaluation/results', [EvaluationController::class, 'results'])->name('evaluation.results');

    Route::get('/headtoteachereval', [HeadTeacherController::class, 'create'])->name('headtoteachereval');
    Route::post('/headtoteachereval', [HeadTeacherController::class, 'store'])->name('headtoteachereval.store');
    Route::get('/evaluation/headtoteacherresults', [HeadTeacherController::class, 'results'])->name('evaluation.headtoteacherresults');

    Route::get('/selfevaluation', [SelfEvaluationController::class, 'create'])->name('selfevaluation');
    Route::post('/selfevaluation', [SelfEvaluationController::class, 'store'])->name('selfevaluation.store');
    Route::get('/evaluation/selfevaluationresults', [SelfEvaluationController::class, 'results'])->name('evaluation.selfevaluationresults');
});



Route::middleware(['auth', 'role:Super Admin,Admin,Secretary'])->group(function () {
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('password.confirm')
        ->name('activity.logs');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('announcement', [AnnouncementController::class, 'index'])->name('announcement');
    Route::post('announcement', [AnnouncementController::class, 'store'])->name('announcement.store');
    Route::put('announcement/{id}', [AnnouncementController::class, 'update'])->name('announcement.update');
    Route::delete('announcement/{id}', [AnnouncementController::class, 'destroy'])->name('announcement.destroy');
});
Route::get('/faculty', [FacultyController::class, 'index'])->name('faculty');
Route::post('/faculty', [FacultyController::class, 'store'])->name('faculty.store');
Route::put('/faculty/{user}', [FacultyController::class, 'update'])->name('faculty.update');
Route::patch('/faculty/{user}/archive', [FacultyController::class, 'archive'])->name('faculty.archive');
Route::patch('/faculty/{user}/restore', [FacultyController::class, 'restore'])->name('faculty.restore');
Route::get('/faculty/archived', [FacultyController::class, 'archived'])->name('faculty.archived');


Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
Route::get('/schedule/create', [ScheduleController::class, 'create'])->name('schedule.create');
Route::post('/schedule', [ScheduleController::class, 'store'])->name('schedule.store');
Route::get('/schedule/{user}', [ScheduleController::class, 'show'])->name('schedule.show');
Route::get('/schedule/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedule.edit');
Route::put('/schedule/{schedule}', [ScheduleController::class, 'update'])->name('schedule.update');
Route::delete('/schedule/{schedule}', [ScheduleController::class, 'destroy'])->name('schedule.destroy');
Route::get('/schedule/{user}/pdf', [ScheduleController::class, 'print_pdf'])->name('schedule.pdf');


Route::middleware(['auth'])->group(function () {
    
  
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::post('/bulletins/store', function(\Illuminate\Http\Request $request) {
        try {

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'message' => 'required|string|max:1000',
                'type' => 'required|in:info,success,warning,danger'
            ]);

            // Create bulletin
            \App\Models\Bulletin::create([
                'title' => $validated['title'],
                'message' => $validated['message'],
                'type' => $validated['type']
            ]);

            // Log success
            \Illuminate\Support\Facades\Log::info('Bulletin created', [
                'user_id' => auth()->id(),
                'title' => $validated['title']
            ]);

            return redirect()->back()->with('success', 'Bulletin posted successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Please fill in all required fields.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Bulletin creation failed', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create bulletin: ' . $e->getMessage());
        }
    })->name('bulletins.store');

    Route::delete('/bulletins/{id}/destroy', function($id) {
        try {
            // Find bulletin
            $bulletin = \App\Models\Bulletin::findOrFail($id);
            
            // Store title for logging
            $title = $bulletin->title;
            
            // Delete
            $bulletin->delete();

            // Log deletion
            \Illuminate\Support\Facades\Log::info('Bulletin deleted', [
                'bulletin_id' => $id,
                'title' => $title,
                'user_id' => auth()->id()
            ]);

            return redirect()->back()->with('success', 'Bulletin deleted successfully!');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Bulletin not found.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Bulletin deletion failed', [
                'error' => $e->getMessage(),
                'bulletin_id' => $id,
                'user_id' => auth()->id()
            ]);
            
            return redirect()->back()->with('error', 'Failed to delete bulletin.');
        }
    })->name('bulletins.destroy');

    // ... your other routes ...
});



Route::get('/student', [StudentController::class, 'index'])->name('student');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{studentId}', [StudentController::class, 'update'])->name('students.update');
Route::get('/students/refresh', [StudentController::class, 'refresh'])->name('students.refresh');


Route::middleware(['auth'])->group(function () {
    Route::get('/masterlist', [MasterlistController::class, 'index'])->name('masterlist');
    Route::get('/masterlist/refresh', [MasterlistController::class, 'refresh'])->name('masterlist.refresh');
    Route::post('/masterlist/store', [MasterlistController::class, 'store'])->name('masterlist.store');
    Route::get('/masterlist/search', [MasterlistController::class, 'search'])->name('masterlist.search');
    Route::post('/masterlist/import', [MasterlistController::class, 'import'])->name('masterlist.import');
    Route::get('/masterlist/export/section', [MasterlistController::class, 'exportSection'])->name('masterlist.export.section');
    Route::get('/masterlist/export/teacher', [MasterlistController::class, 'exportTeacher'])->name('masterlist.export.teacher');
    Route::get('/masterlist/export/section-specific', [MasterlistController::class, 'exportSectionSpecific'])->name('masterlist.export.section.specific');
});

Route::middleware(['auth', 'role:Super Admin,Admin,Secretary,Faculty'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
    Route::post('/attendance/update', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::post('/attendance/bulk-update', [AttendanceController::class, 'bulkUpdate'])->name('attendance.bulk.update');
    Route::post('/attendance/mark-student', [AttendanceController::class, 'markStudentAttendance'])->name('attendance.mark.student');
    Route::get('/attendance/student/{student_id}', [AttendanceController::class, 'getStudentAttendance'])->name('attendance.student');
    Route::get('/attendance/stats/{schedule_id}', [AttendanceController::class, 'getAttendanceStats'])->name('attendance.stats');
    Route::get('/attendance/refresh', [AttendanceController::class, 'refresh'])->name('attendance.refresh');
});

Route::middleware(['auth', 'api'])->prefix('api')->group(function () {
    Route::post('/attendance/toggle', [AttendanceController::class, 'toggleAttendance']);
    Route::get('/attendance/summary/{schedule_id}', [AttendanceController::class, 'getSummary']);
});


Route::middleware(['auth', 'role:Super Admin,Admin'])->get('/logs', function () {
    return view('logs.index');
})->name('logs.index');


Route::get("verify",[TwoFactorCodeController::class, 'verify'])->name('verify');
Route::get("verify/resend",[TwoFactorCodeController::class, 'resend'])->name('verify.resend');
Route::post("verify",[TwoFactorCodeController::class, 'verifyPost'])->name('verify.post');

Route::get('/faculty-evaluations', [FacultyEvaluationApiFetcherController::class, 'index'])->name('faculty-evaluations.index');


Route::prefix('students')->group(function () {
    Route::get('/', [StudentApiController::class, 'index'])->name('students.index');
    Route::get('/college', [StudentApiController::class, 'college'])->name('students.college');
    Route::get('/senior-high', [StudentApiController::class, 'seniorHigh'])->name('students.senior-high');
});


require __DIR__.'/auth.php';