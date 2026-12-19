<?php



use App\Http\Controllers\GoogleController;
use App\Http\Controllers\LearnController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

// Chỉ cho khách (chưa đăng nhập)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
 
});

Route::get('/auth/google', [GoogleController::class, 'redirect'])->middleware('throttle:20,1');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->middleware('throttle:20,1');

Route::middleware('auth')->group(function () {
    Route::post('/auth/google/link', [GoogleController::class, 'startLink']);
    Route::post('/auth/google/unlink', [GoogleController::class, 'unlink']);
});

// Chỉ cho người đã đăng nhập
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Làm bài: bắt buộc đăng nhập
Route::middleware('auth')->group(function () {
Route::get('/quiz/{subject:slug}', [QuizController::class, 'choose']);
Route::get('/quiz/{subject:slug}/play', [QuizController::class, 'play']);
Route::post('/quiz/{subject:slug}', [QuizController::class, 'submit']);
Route::post('/quiz/{subject:slug}/check', [QuizController::class, 'check']);
    Route::get('/attempts/{attempt}', [QuizController::class, 'result']);
    Route::get('/history', [QuizController::class, 'history']);
    Route::get('/rewards', [RewardController::class, 'index']);
Route::post('/rewards/equip', [RewardController::class, 'equip']);
Route::post('/avatar', [AvatarController::class, 'update']);
Route::delete('/avatar', [AvatarController::class, 'destroy']);
Route::get('/settings', [SettingsController::class, 'edit']);
Route::patch('/settings/profile', [SettingsController::class, 'updateProfile']);
Route::put('/settings/password', [SettingsController::class, 'updatePassword']);
Route::get('/review', [ReviewController::class, 'index']);
Route::get('/review/{subject:slug}', [ReviewController::class, 'subject']);
Route::get('/attempts/{attempt}/retry', [ReviewController::class, 'attempt']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('subjects', Admin\SubjectController::class)->except('show');
    Route::get('/questions/import', [Admin\ImportController::class, 'form'])->name('questions.import');
Route::post('/questions/import', [Admin\ImportController::class, 'import'])->name('questions.import.store');
    Route::resource('questions', Admin\QuestionController::class)->except('show');
    Route::get('/imports', [Admin\QuestionImportController::class, 'index'])->name('imports.index');
Route::get('/imports/{import}', [Admin\QuestionImportController::class, 'show'])->name('imports.show');
Route::delete('/imports/{import}', [Admin\QuestionImportController::class, 'destroy'])->name('imports.destroy');
    Route::resource('presets', Admin\PresetController::class)->except('show');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [Admin\UserController::class, 'toggleRole'])->name('users.role');
    Route::patch('/users/{user}/ban', [Admin\UserController::class, 'toggleBan'])->name('users.ban');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{user}/edit', [Admin\UserController::class, 'edit'])->name('users.edit');
Route::patch('/users/{user}/progress', [Admin\UserController::class, 'setProgress'])->name('users.progress');
Route::post('/users/{user}/xp', [Admin\UserController::class, 'addXp'])->name('users.xp');
Route::patch('/users/{user}/ranking', [Admin\UserController::class, 'toggleRanking'])->name('users.ranking');
Route::resource('rewards', Admin\RewardController::class)->except('show');
Route::delete('/users/{user}/avatar', [Admin\UserController::class, 'removeAvatar'])->name('users.avatar.remove');
Route::patch('/users/{user}/info', [Admin\UserController::class, 'updateInfo'])->name('users.info');
Route::get('/adjustments', [Admin\AdjustmentController::class, 'index'])->name('adjustments.index');
Route::resource('badges', Admin\BadgeController::class)->except('show');
Route::resource('lessons', Admin\LessonController::class)->except('show');
Route::get('/rankings', [Admin\RankingController::class, 'index'])->name('rankings.index');
Route::post('/rankings', [Admin\RankingController::class, 'store'])->name('rankings.store');
Route::get('/rankings/{period}', [Admin\RankingController::class, 'show'])->name('rankings.show');
Route::delete('/rankings/{period}', [Admin\RankingController::class, 'destroy'])->name('rankings.destroy');
Route::post('/rankings/{period}/award', [Admin\RankingController::class, 'award'])->name('rankings.award');

Route::resource('ranking-rules', Admin\RankingRuleController::class)
    ->except('show')
    ->parameters(['ranking-rules' => 'rule']);
});

Route::get('/leaderboard', [LeaderboardController::class, 'index']);
Route::get('/profile/{user}', [ProfileController::class, 'show']);
Route::get('/me', [ProfileController::class, 'me'])->middleware('auth');
Route::get('/learn', [LearnController::class, 'index']);
Route::get('/learn/{lesson}', [LearnController::class, 'show']);
Route::view('/about', 'about');
