<?php

   use App\Http\Controllers\Admin\BlogController as AdminBlogController;
   use App\Http\Controllers\Admin\NewsletterController;
   use App\Http\Controllers\Admin\ProductController as AdminProductController;
   use App\Http\Controllers\BlogController;
   use App\Http\Controllers\CartController;
   use App\Http\Controllers\CheckoutController;
   use App\Http\Controllers\NewsletterController as FrontNewsletterController;
   use App\Http\Controllers\ProductController;
   use Illuminate\Support\Facades\Auth;
   use Illuminate\Support\Facades\Route;
   use App\Http\Controllers\HomeController;

   Route::get('/', function () {
       $products = App\Models\Product::inRandomOrder()->take(9)->get();
       return view('welcome', compact('products'));
   });

   Auth::routes();

   Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

   Route::get('/products', [ProductController::class, 'index'])->name('products.index')->middleware('auth');
   Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show')->middleware('auth');

   Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add')->middleware('auth');
   Route::get('/cart', [CartController::class, 'index'])->name('cart.index')->middleware('auth');
   Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove')->middleware('auth');
   Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

   Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index')->middleware('auth');
   Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('auth');

   Route::post('/newsletter', [FrontNewsletterController::class, 'store'])->name('newsletter.store');

   Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
   Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');

   Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
       Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products.index');
       Route::get('/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
       Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');
       Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
       Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');
       Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');

       Route::get('/newsletters', [NewsletterController::class, 'index'])->name('admin.newsletters.index');
       Route::delete('/newsletters/{newsletter}', [NewsletterController::class, 'destroy'])->name('admin.newsletters.destroy');
       Route::get('/newsletters/send', [NewsletterController::class, 'send'])->name('admin.newsletters.send');
       Route::post('/newsletters/send', [NewsletterController::class, 'sendNewsletter'])->name('admin.newsletters.sendNewsletter');

       Route::get('/blogs', [AdminBlogController::class, 'index'])->name('admin.blogs.index');
       Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('admin.blogs.create');
       Route::post('/blogs', [AdminBlogController::class, 'store'])->name('admin.blogs.store');
       Route::get('/blogs/{blog}/edit', [AdminBlogController::class, 'edit'])->name('admin.blogs.edit');
       Route::put('/blogs/{blog}', [AdminBlogController::class, 'update'])->name('admin.blogs.update');
       Route::delete('/blogs/{blog}', [AdminBlogController::class, 'destroy'])->name('admin.blogs.destroy');
       Route::post('/blogs/{blog}/publish', [AdminBlogController::class, 'publish'])->name('admin.blogs.publish');
   });

   Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/blogs', [App\Http\Controllers\Admin\BlogController::class, 'index'])->name('admin.blogs.index');
    Route::get('/blogs/create', [App\Http\Controllers\Admin\BlogController::class, 'create'])->name('admin.blogs.create');
    Route::post('/blogs', [App\Http\Controllers\Admin\BlogController::class, 'store'])->name('admin.blogs.store');
    Route::get('/blogs/{blog}/edit', [App\Http\Controllers\Admin\BlogController::class, 'edit'])->name('admin.blogs.edit');
    Route::put('/blogs/{blog}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('admin.blogs.update');
    Route::delete('/blogs/{blog}', [App\Http\Controllers\Admin\BlogController::class, 'destroy'])->name('admin.blogs.destroy');
});

Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');


Route::get('/home', 'HomeController@index');
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/blog/{id}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');