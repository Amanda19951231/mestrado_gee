<?php

use App\Http\Controllers\AnalisesController;
use App\Http\Controllers\AvioesController;
use App\Http\Controllers\CombustaoEstacionariaController;
use App\Http\Controllers\DownstreamController;
use App\Http\Controllers\GerenciamentosController;
use App\Http\Controllers\PotencialGasesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransportesController;
use App\Http\Controllers\SetoresController;
use App\Http\Controllers\TiposCaminhaoAnalisesController;
use App\Http\Controllers\TiposCaminhaoController;
use App\Http\Controllers\UpstreamController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\Escopo3AvioesController;
use App\Http\Controllers\FugitivasController;
use App\Http\Controllers\FugitivasKyotoController;
use App\Http\Controllers\VariaveisCombustaoEstacionariaController;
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

//VIAGEM DE AVIOES
Route::get('avioes', [Escopo3AvioesController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('avioes');

Route::get('/avioes/grafico', [Escopo3AvioesController::class, 'grafico'])->middleware(['auth', 'verified'])
    ->name('avioes.grafico');

Route::get('/avioes/dados', [Escopo3AvioesController::class, 'dados'])->middleware(['auth', 'verified'])
    ->name('avioes.dados');

Route::get('avioes/create', [Escopo3AvioesController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('avioes.create');

Route::post('avioes/save', [Escopo3AvioesController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('avioes.save');

Route::get('avioes/{id}/edit', [Escopo3AvioesController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('avioes.edit');

Route::put('avioes/{id}/', [Escopo3AvioesController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('avioes.update');

Route::delete('avioes/{id}', [Escopo3AvioesController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('avioes.destroy');

//POTENCIAL GEE
Route::get('/potencial_gases', [PotencialGasesController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('potencial_gases');

Route::get('/potencial_gases/create', [PotencialGasesController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('potencial_gases.create');

Route::post('/potencial_gases/save', [PotencialGasesController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('potencial_gases.save');

Route::get('/potencial_gases/{id}/edit', [PotencialGasesController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('potencial_gases.edit');

Route::put('/potencial_gases/{id}/', [PotencialGasesController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('potencial_gases.update');

Route::delete('/potencial_gases/{id}', [PotencialGasesController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('potencial_gases.destroy');

//VARIAVEIS DE AVIÕES
Route::get('/variaveis_avioes', [AvioesController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('variaveis_avioes');

Route::get('/variaveis_avioes/create', [AvioesController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('variaveis_avioes.create');

Route::post('/variaveis_avioes/save', [AvioesController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('variaveis_avioes.save');

Route::get('/variaveis_avioes/{id}/edit', [AvioesController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('variaveis_avioes.edit');

Route::put('/variaveis_avioes/{id}/', [AvioesController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('variaveis_avioes.update');

Route::delete('/variaveis_avioes/{id}', [AvioesController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('variaveis_avioes.destroy');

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

//COMBUSTÃO ESTACIONARIA
Route::get('/combustao_estacionaria', [CombustaoEstacionariaController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('combustao_estacionaria');

Route::get('/combustao_estacionaria/grafico', [CombustaoEstacionariaController::class, 'grafico'])->middleware(['auth', 'verified'])
    ->name('combustao_estacionaria.grafico');

Route::get('/combustao_estacionaria/dados', [CombustaoEstacionariaController::class, 'dados'])->middleware(['auth', 'verified'])
    ->name('combustao_estacionaria.dados');

Route::get('/combustao_estacionaria/create', [CombustaoEstacionariaController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('combustao_estacionaria.create');

Route::post('/combustao_estacionaria', [CombustaoEstacionariaController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('combustao_estacionaria.store');

Route::get('/combustao_estacionaria/{id}/edit', [CombustaoEstacionariaController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('combustao_estacionaria.edit');  

Route::put('/combustao_estacionaria/{id}', [CombustaoEstacionariaController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('combustao_estacionaria.update');

Route::delete('/combustao_estacionaria/{id}', [CombustaoEstacionariaController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('combustao_estacionaria.destroy');

//FATORES DE EMISSÃO COMBUSTÃO ESTACIONARIA
Route::get('/variaveis_combustao_estacionaria', [VariaveisCombustaoEstacionariaController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('variaveis_combustao_estacionaria');

Route::get('/variaveis_combustao_estacionaria/create', [VariaveisCombustaoEstacionariaController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('variaveis_combustao_estacionaria.create');

Route::post('/variaveis_combustao_estacionaria', [VariaveisCombustaoEstacionariaController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('variaveis_combustao_estacionaria.store');

Route::get('/variaveis_combustao_estacionaria/{id}/edit', [VariaveisCombustaoEstacionariaController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('variaveis_combustao_estacionaria.edit');  

Route::put('/variaveis_combustao_estacionaria/{id}', [VariaveisCombustaoEstacionariaController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('variaveis_combustao_estacionaria.update');

Route::delete('/variaveis_combustao_estacionaria/{id}', [VariaveisCombustaoEstacionariaController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('variaveis_combustao_estacionaria.destroy');

//FUGITIVAS
Route::get('/fugitivas', [FugitivasController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('fugitivas');

Route::get('/fugitivas/create', [FugitivasController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('fugitivas.create');

Route::post('/fugitivas', [FugitivasController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('fugitivas.store');

Route::get('/fugitivas/{id}/edit', [FugitivasController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('fugitivas.edit');  

Route::put('/fugitivas/{id}', [FugitivasController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('fugitivas.update');

Route::delete('/fugitivas/{id}', [FugitivasController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('fugitivas.destroy');

//FUGITIVAS NÃO KYOTO
Route::get('/fugitivas_nao_kyoto', [FugitivasKyotoController::class, 'index'])->middleware(['auth', 'verified'])
    ->name('fugitivas_nao_kyoto');

Route::get('/fugitivas_nao_kyoto/create', [FugitivasKyotoController::class, 'create'])->middleware(['auth', 'verified'])
    ->name('fugitivas_nao_kyoto.create');

Route::post('/fugitivas_nao_kyoto', [FugitivasKyotoController::class, 'store'])->middleware(['auth', 'verified'])
    ->name('fugitivas_nao_kyoto.store');

Route::get('/fugitivas_nao_kyoto/{id}/edit', [FugitivasKyotoController::class, 'edit'])->middleware(['auth', 'verified'])
    ->name('fugitivas_nao_kyoto.edit');  

Route::put('/fugitivas_nao_kyoto/{id}', [FugitivasKyotoController::class, 'update'])->middleware(['auth', 'verified'])
    ->name('fugitivas_nao_kyoto.update');

Route::delete('/fugitivas_nao_kyoto/{id}', [FugitivasKyotoController::class, 'destroy'])->middleware(['auth', 'verified'])
    ->name('fugitivas_nao_kyoto.destroy');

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
