<?php

use Illuminate\Support\Facades\Route;
use Modules\Backend\Http\Controllers\Auth\LoginController;
use Modules\Backend\Http\Controllers\BlogCategoryController;
use Modules\Backend\Http\Controllers\BlogController;
use Modules\Backend\Http\Controllers\BrandController;
use Modules\Backend\Http\Controllers\Cms\BlogCmsController;
use Modules\Backend\Http\Controllers\Cms\ContactUsCmsController;
use Modules\Backend\Http\Controllers\DashboardController;
use Modules\Backend\Http\Controllers\ProfileController;
use Modules\Backend\Http\Controllers\RoleController;
use Modules\Backend\Http\Controllers\SettingController;
use Modules\Backend\Http\Controllers\TestimonialController;
use Modules\Backend\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('admin')->name('admin.')->middleware(['guest'])->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.post');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard.index'));

    Route::group(['middleware' => ['permission:view_dashboard']], function () {
        Route::resource('dashboard', DashboardController::class)->only(['index'])->names('dashboard');
    });

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Generic Status Update
    Route::get('status/update/{model}/{id}', [DashboardController::class, 'updateStatus'])->name('status.update');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile_update');

    // Admin User Management
    Route::middleware(['permission:view_users'])->group(function () {
        Route::get('admins', [UserController::class, 'index'])->defaults('type', 'admin')->name('admins.index');
        Route::get('admins/data', [UserController::class, 'adminData'])->name('admins.data');
    });
    Route::middleware(['permission:create_users'])->group(function () {
        Route::get('admins/create', [UserController::class, 'create'])->defaults('type', 'admin')->name('admins.create');
        Route::post('admins/store', [UserController::class, 'store'])->defaults('type', 'admin')->name('admins.store');
    });
    Route::middleware(['permission:edit_users'])->group(function () {
        Route::get('admins/edit/{id}', [UserController::class, 'edit'])->defaults('type', 'admin')->name('admins.edit');
        Route::post('admins/update/{id}', [UserController::class, 'update'])->defaults('type', 'admin')->name('admins.update');
    });
    Route::middleware(['permission:delete_users'])->group(function () {
        Route::get('admins/delete/{id}', [UserController::class, 'destroy'])->defaults('type', 'admin')->name('admins.delete');
    });

    // Roles and Permissions
    Route::middleware(['permission:view_roles'])->group(function () {
        Route::get('roles/data', [RoleController::class, 'data'])->name('roles.data');
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
    });
    Route::middleware(['permission:create_roles'])->group(function () {
        Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
    });
    Route::middleware(['permission:edit_roles'])->group(function () {
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    });
    Route::middleware(['permission:delete_roles'])->group(function () {
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });

    // Masters: Brand Management
    Route::middleware(['permission:view_brands'])->group(function () {
        Route::get('brand', [BrandController::class, 'index'])->name('brand.index');
        Route::get('brand/data', [BrandController::class, 'data'])->name('brand.data');
    });
    Route::middleware(['permission:create_brands'])->group(function () {
        Route::get('brand/create', [BrandController::class, 'create'])->name('brand.create');
        Route::post('brand/store', [BrandController::class, 'store'])->name('brand.store');
    });
    Route::middleware(['permission:edit_brands'])->group(function () {
        Route::get('brand/edit/{id}', [BrandController::class, 'edit'])->name('brand.edit');
        Route::post('brand/update/{id}', [BrandController::class, 'update'])->name('brand.update');
        Route::post('brand/sort-order', [BrandController::class, 'updateSortOrder'])->name('brand.sort');
    });
    Route::middleware(['permission:delete_brands'])->group(function () {
        Route::get('brand/delete/{id}', [BrandController::class, 'destroy'])->name('brand.delete');
    });

    // Blog Category Management
    Route::middleware(['permission:view_blog_categories'])->group(function () {
        Route::get('blog-category', [BlogCategoryController::class, 'index'])->name('blog-category.index');
        Route::get('blog-category/data', [BlogCategoryController::class, 'data'])->name('blog-category.data');
        Route::post('blog-category/sort-order', [BlogCategoryController::class, 'updateSortOrder'])->name('blog-category.sort');
    });
    Route::middleware(['permission:create_blog_categories'])->group(function () {
        Route::get('blog-category/create', [BlogCategoryController::class, 'create'])->name('blog-category.create');
        Route::post('blog-category/store', [BlogCategoryController::class, 'store'])->name('blog-category.store');
    });
    Route::middleware(['permission:edit_blog_categories'])->group(function () {
        Route::get('blog-category/edit/{id}', [BlogCategoryController::class, 'edit'])->name('blog-category.edit');
        Route::post('blog-category/update/{id}', [BlogCategoryController::class, 'update'])->name('blog-category.update');
        Route::get('blog-category/status/{id}', [BlogCategoryController::class, 'status'])->name('blog-category.status');
    });
    Route::middleware(['permission:delete_blog_categories'])->group(function () {
        Route::get('blog-category/delete/{id}', [BlogCategoryController::class, 'destroy'])->name('blog-category.delete');
    });

    // Blog Management
    Route::middleware(['permission:view_blogs'])->group(function () {
        Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('blog/data', [BlogController::class, 'data'])->name('blog.data');
    });
    Route::middleware(['permission:create_blogs'])->group(function () {
        Route::get('blog/create', [BlogController::class, 'create'])->name('blog.create');
        Route::post('blog/store', [BlogController::class, 'store'])->name('blog.store');
    });
    Route::middleware(['permission:edit_blogs'])->group(function () {
        Route::get('blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
        Route::post('blog/update/{id}', [BlogController::class, 'update'])->name('blog.update');
        Route::get('blog/status/{id}', [BlogController::class, 'status'])->name('blog.status');
    });
    Route::middleware(['permission:delete_blogs'])->group(function () {
        Route::get('blog/delete/{id}', [BlogController::class, 'destroy'])->name('blog.delete');
    });

    // Testimonial Management
    Route::middleware(['permission:view_testimonials'])->group(function () {
        Route::get('testimonial', [TestimonialController::class, 'index'])->name('testimonial.index');
        Route::get('testimonial/data', [TestimonialController::class, 'data'])->name('testimonial.data');
    });
    Route::middleware(['permission:create_testimonials'])->group(function () {
        Route::get('testimonial/create', [TestimonialController::class, 'create'])->name('testimonial.create');
        Route::post('testimonial/store', [TestimonialController::class, 'store'])->name('testimonial.store');
    });
    Route::middleware(['permission:edit_testimonials'])->group(function () {
        Route::get('testimonial/edit/{id}', [TestimonialController::class, 'edit'])->name('testimonial.edit');
        Route::post('testimonial/update/{id}', [TestimonialController::class, 'update'])->name('testimonial.update');
        Route::get('testimonial/status/{id}', [TestimonialController::class, 'status'])->name('testimonial.status');
    });
    Route::middleware(['permission:delete_testimonials'])->group(function () {
        Route::get('testimonial/delete/{id}', [TestimonialController::class, 'destroy'])->name('testimonial.delete');
    });

    // CMS Pages
    Route::prefix('cms')->middleware(['permission:view_cms_pages'])->group(function () {
        Route::get('blog-cms', [BlogCmsController::class, 'edit'])->name('blog_cms');
        Route::post('blog-cms/{id}', [BlogCmsController::class, 'update'])->name('blog_cms_update');

        Route::get('contact-us', [ContactUsCmsController::class, 'edit'])->name('contact_us_cms');
        Route::post('contact-us/{id}', [ContactUsCmsController::class, 'update'])->name('contact_us_cms_update');
    });

    // Settings
    Route::middleware(['permission:manage_settings'])->prefix('settings')->name('settings.')->group(function () {
        Route::get('system', [SettingController::class, 'system'])->name('system');
        Route::post('system', [SettingController::class, 'systemUpdate'])->name('system.update');
        Route::get('smtp', [SettingController::class, 'smtp'])->name('smtp');
        Route::post('smtp', [SettingController::class, 'smtpUpdate'])->name('smtp.update');
        Route::post('smtp/test', [SettingController::class, 'smtpTest'])->name('smtp.test');
    });
});
