<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;
use App\Models\ModelSetores;
use Exception;

class SetoresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setores = ModelSetores::get();

        return Inertia::render('Setores/Index', [
            'setores' => $setores
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Setores/Create', [
            'setor' => null,
            'method' => 'post',
            'actionUrl' => route('setores.save')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nomeSetor' => 'required|string|max:255',
            ]);

            $setor = ModelSetores::create([
                // ajuste aqui caso seu DB use outro nome de coluna
                'setor' => $validated['nomeSetor'],
            ]);

            Log::info('Novo setor cadastrado', [
                'id' => $setor->id_setor ?? $setor->id,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()
                ->route('setores')
                ->with('success', 'Setor cadastrado com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao cadastrar setor', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $request->all(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao cadastrar setor. Verifique os dados.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $setor = ModelSetores::findOrFail($id);

        return Inertia::render('Setores/Create', [
            'setor' => $setor,
            'method' => 'put',
            'actionUrl' => route('setores.update', $id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'nomeSetor' => 'required|string|max:255',
            ]);

            $setor = ModelSetores::findOrFail($id);
            $setor->update([
                'setor' => $validated['nomeSetor'],
            ]);

            Log::info('Setor atualizado', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()
                ->route('setores')
                ->with('success', 'Setor atualizado com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao atualizar setor', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao atualizar setor.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $setor = ModelSetores::findOrFail($id);
            $setor->delete();

            Log::info('Setor excluído', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->route('setores')
                ->with('success', 'Setor excluído com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao excluir setor', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao excluir setor.');
        }
    }
}
