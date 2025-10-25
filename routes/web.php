<?php

use App\Http\Controllers\AnalisesController;
use App\Http\Controllers\DownstreamController;
use App\Http\Controllers\GerenciamentosController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransportesController;
use App\Http\Controllers\SetoresController;
use App\Http\Controllers\TiposCaminhaoAnalisesController;
use App\Http\Controllers\TiposCaminhaoController;
use App\Http\Controllers\UpstreamController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\VariaveisEnergiasCombustiveisController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

//TIPOS DE CAMINHOES
Route::get('/tipos_caminhoes', [TiposCaminhaoController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes');

Route::get('/tipos_caminhoes/create', [TiposCaminhaoController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes.create');

Route::post('/tipos_caminhoes/save', [TiposCaminhaoController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes.save');

Route::get('/tipos_caminhoes/{id}/edit', [TiposCaminhaoController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes.edit');

Route::put('/tipos_caminhoes/{id}/', [TiposCaminhaoController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes.update');

Route::delete('/tipos_caminhoes/{id}', [TiposCaminhaoController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes.destroy');


//TIPOS DE CAMINHOES ANALISES
Route::get('/tipos_caminhoes_analises', [TiposCaminhaoAnalisesController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes_analises');

Route::get('/tipos_caminhoes_analises/create', [TiposCaminhaoAnalisesController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes_analises.create');

Route::post('/tipos_caminhoes_analises/save', [TiposCaminhaoAnalisesController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes_analises.save');

Route::get('/tipos_caminhoes_analises/{id}/edit', [TiposCaminhaoAnalisesController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes_analises.edit');

Route::put('/tipos_caminhoes_analises/{id}/', [TiposCaminhaoAnalisesController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes_analises.update');

Route::delete('/tipos_caminhoes_analises/{id}', [TiposCaminhaoAnalisesController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('tipos_caminhoes_analises.destroy');

//ANALISES
Route::get('/analises', [AnalisesController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('analises');

//GERENCIAMENTOS
Route::get('/gerenciamentos', [GerenciamentosController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('gerenciamentos');

//UPSTREAM
Route::get('/upstream', [UpstreamController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('upstream');

Route::get('/upstream/grafico', [UpstreamController::class, 'grafico'])->middleware(['auth', 'verified'])
    ->name('upstream.grafico');

Route::get('/upstream/dados', [UpstreamController::class, 'dados'])->middleware(['auth', 'verified'])
    ->name('upstream.dados');

Route::get('/upstream/create', [UpstreamController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('upstream.create');

Route::post('/upstream/save', [UpstreamController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('upstream.save');

Route::get('/upstream/{id}/edit', [UpstreamController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('upstream.edit');

Route::put('/upstream/{id}/', [UpstreamController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('upstream.update');

Route::delete('/upstream/{id}', [UpstreamController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('upstream.destroy');

//DOWNSTREAM
Route::get('/downstreams', [DownstreamController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('downstream');

Route::get('/downstreams/grafico', [DownstreamController::class, 'grafico'])->middleware(['auth', 'verified'])
    ->name('downstream.grafico');

Route::get('/downstreams/dados', [DownstreamController::class, 'dados'])->middleware(['auth', 'verified'])
    ->name('downstream.dados');

Route::get('/downstream/create', [DownstreamController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('downstream.create');

Route::post('/downstream/save', [DownstreamController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('downstream.save');

Route::get('/downstream/{id}/edit', [DownstreamController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('downstream.edit');

Route::put('/downstream/{id}/', [DownstreamController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('downstream.update');

Route::delete('/downstream/{id}', [DownstreamController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('downstream.destroy');

//SETORES
Route::get('/setores', [SetoresController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('setores');
Route::get('/setores/create', [SetoresController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('setores.create');
Route::post('/setores/save', [SetoresController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('setores.save');
Route::get('/setores/{id}/edit', [SetoresController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('setores.edit');
Route::put('/setores/{id}/update', [SetoresController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('setores.update');
Route::delete('/setores/{id}/destroy', [SetoresController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('setores.destroy');

//USUARIOS
Route::get('/usuarios', [UsuariosController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('usuarios');
Route::get('/usuarios/create', [UsuariosController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('usuarios.create');
Route::get('/usuarios/save', [UsuariosController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('usuarios.save');
Route::get('/usuarios/edit', [UsuariosController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('usuarios.edit');
Route::get('/usuarios/update', [UsuariosController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('usuarios.update');
Route::get('/usuarios/destroy', [UsuariosController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('usuarios.destroy');

//VARIAVEIS
Route::middleware(['auth'])->group(function () {
    Route::get('/combustiveis', [VariaveisEnergiasCombustiveisController::class, 'index'])
        ->name('combustiveis.index');

    Route::get('/combustiveis/create', [VariaveisEnergiasCombustiveisController::class, 'create'])
        ->name('combustiveis.create');

    Route::post('/combustiveis', [VariaveisEnergiasCombustiveisController::class, 'store'])
        ->name('combustiveis.store');

    Route::get('/combustiveis/{id}/edit', [VariaveisEnergiasCombustiveisController::class, 'edit'])
        ->name('combustiveis.edit');

    Route::put('/combustiveis/{id}', [VariaveisEnergiasCombustiveisController::class, 'update'])
        ->name('combustiveis.update');

    Route::delete('/combustiveis/{id}', [VariaveisEnergiasCombustiveisController::class, 'destroy'])
        ->name('combustiveis.destroy');
});

//DADOS DE GERENCIAMENTO
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
