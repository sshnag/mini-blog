    <?php

    use App\Http\Controllers\PostController;
    use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Admin\CommentsManagement;
    use App\Livewire\Admin\PostsManagement;
    use App\Livewire\Admin\UsersManagement;
    use App\Livewire\Posts\PostFeed;
    use App\Livewire\UserProfile;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        return view('welcome');
    })->name('home');
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
    Route::middleware(['auth'])->group(function () {
        Route::get('/posts', PostFeed::class)->name('posts.index');
        Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
                Route::get('/posts/list', [PostController::class, 'postslist'])->name('posts.list');

    Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/profile/{user}', [ProfileController::class, 'index'])->name('profile');

    });


    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

    // Admin routes
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/posts', [AdminController::class, 'posts'])->name('posts');
        Route::get('/comments', [AdminController::class, 'comments'])->name('comments');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
    });


    require __DIR__.'/auth.php';
