<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;
use App\Models\ModelTiposCaminhoes;
use Exception;

class TiposCaminhaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $variaveis = ModelTiposCaminhoes::get();

        return Inertia::render('TiposCaminhoes/Index', [
            'items' => $variaveis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('TiposCaminhoes/Create', [
            'registro' => null,
            'method' => 'post',
            'actionUrl' => route('tipos_caminhoes.save')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255',
            ]);

            $tipo = ModelTiposCaminhoes::create([
                'nome' => $validated['nome'],
            ]);

            Log::info('Novo tipo de caminhão cadastrado', [
                'id' => $tipo->id,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()
                ->route('tipos_caminhoes')
                ->with('success', 'Tipo de caminhão cadastrado com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao cadastrar tipo de caminhão', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $request->all(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao cadastrar tipo de caminhão. Verifique os dados.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $registro = ModelTiposCaminhoes::findOrFail($id);

        return Inertia::render('TiposCaminhoes/Create', [
            'registro' => $registro,
            'method' => 'put',
            'actionUrl' => route('tipos_caminhoes.update', $id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255',
            ]);

            $tipo = ModelTiposCaminhoes::findOrFail($id);
            $tipo->update([
                'nome' => $validated['nome'],
            ]);

            Log::info('Tipo de caminhão atualizado', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()
                ->route('tipos_caminhoes')
                ->with('success', 'Tipo de caminhão atualizado com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao atualizar tipo de caminhão', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao atualizar tipo de caminhão.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $tipo = ModelTiposCaminhoes::findOrFail($id);
            $tipo->delete();

            Log::info('Tipo de caminhão excluído', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->route('tipos_caminhoes')
                ->with('success', 'Registro excluído com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao excluir tipo de caminhão', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao excluir tipo de caminhão.');
        }
    }
}
