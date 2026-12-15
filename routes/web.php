<?php

use App\Http\Controllers\Admin\{
    AuthController,
    DeployController,
    LinkController,
    TechnologyController,
};
use App\Http\Controllers\Admin\Cv\{
    PdfController,
    ProfileController,
    SkillController,
    WorkExperienceController,
};
use App\Http\Controllers\Admin\Portfolio\{
    AboutController,
    IntroController,
    ProjectController,
    RepositoryController,
};
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'userLogin']);
Route::post('/login/demo', [AuthController::class, 'demoLogin']);

Route::middleware(['auth:web'])->group(function () {
    Route::get('/', [ProfileController::class, 'view'])->name('profile.view');

    Route::prefix('cv')->group(function () {
        Route::prefix('deploy')->group(function () {
            Route::get('/', [DeployController::class, 'view'])->defaults('site', 'cv')->name('cv-deploy.view');
            Route::post('/', [DeployController::class, 'deploy'])->defaults('site', 'cv')->name('cv-deploy.run');
        });

        Route::put('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

        Route::prefix('skills')->group(function () {
            Route::get('/', [SkillController::class, 'view'])->name('skills.view');
            Route::put('/', [SkillController::class, 'edit'])->name('skills.edit');
        });

        Route::prefix('work-experiences')->group(function () {
            Route::get('/', [WorkExperienceController::class, 'list'])->name('work-experiences.list');
            Route::get('/new', [WorkExperienceController::class, 'new'])->name('work-experiences.new');
            Route::get('/{id}', [WorkExperienceController::class, 'view'])->name('work-experiences.view');
            Route::post('/', [WorkExperienceController::class, 'add'])->name('work-experiences.add');
            Route::put('/{id}', [WorkExperienceController::class, 'edit'])->name('work-experiences.edit');
            Route::delete('/{id}', [WorkExperienceController::class, 'delete'])->name('work-experiences.delete');
        });

        Route::prefix('pdf')->group(function () {
            Route::get('/', [PdfController::class, 'view'])->name('pdf.view');
            Route::get('/file', [PdfController::class, 'getPdfFile'])->name('pdf.file');
            Route::post('/', [PdfController::class, 'generate'])->name('pdf.generate');
        });
    });

    Route::prefix('portfolio')->group(function () {
        Route::prefix('deploy')->group(function () {
            Route::get('/', [DeployController::class, 'view'])->defaults('site', 'portfolio')->name('portfolio-deploy.view');
            Route::post('/', [DeployController::class, 'deploy'])->defaults('site', 'portfolio')->name('portfolio-deploy.run');
        });

        Route::prefix('intro')->group(function () {
            Route::get('/', [IntroController::class, 'view'])->name('intro.view');
            Route::put('/', [IntroController::class, 'edit'])->name('intro.edit');
        });

        Route::prefix('about')->group(function () {
            Route::get('/', [AboutController::class, 'view'])->name('about.view');
            Route::put('/', [AboutController::class, 'edit'])->name('about.edit');
        });

        Route::prefix('repositories')->group(function () {
            Route::get('/', [RepositoryController::class, 'list'])->name('repositories.list');
            Route::post('/', [RepositoryController::class, 'add'])->name('repositories.add');
            Route::delete('/{id}', [RepositoryController::class, 'delete'])->name('repositories.delete');
        });

        Route::prefix('projects')->group(function () {
            Route::get('/', [ProjectController::class, 'list'])->name('projects.list');
            Route::get('/new', [ProjectController::class, 'new'])->name('projects.new');
            Route::get('/{id}', [ProjectController::class, 'view'])->name('projects.view');
            Route::post('/', [ProjectController::class, 'add'])->name('projects.add');
            Route::put('/{id}', [ProjectController::class, 'edit'])->name('projects.edit');
            Route::delete('/{id}', [ProjectController::class, 'delete'])->name('projects.delete');
        });
    });

    Route::prefix('technologies')->group(function () {
        Route::get('/', [TechnologyController::class, 'view'])->name('technologies.view');
        Route::post('/', [TechnologyController::class, 'add'])->name('technologies.add');
        Route::delete('/{id}', [TechnologyController::class, 'delete'])->name('technologies.delete');
    });

    Route::prefix('links')->group(function () {
        Route::get('/', [LinkController::class, 'list'])->name('links.list');
        Route::get('/new', [LinkController::class, 'new'])->name('links.new');
        Route::get('/{id}', [LinkController::class, 'view'])->name('links.view');
        Route::post('/', [LinkController::class, 'add'])->name('links.add');
        Route::put('/{id}', [LinkController::class, 'edit'])->name('links.edit');
        Route::delete('/{id}', [LinkController::class, 'delete'])->name('links.delete');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
