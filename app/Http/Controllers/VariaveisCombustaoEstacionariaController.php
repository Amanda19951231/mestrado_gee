<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Exception;
use App\Models\ModelVariaeisCombustaoEstacionaria;

class VariaveisCombustaoEstacionariaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $variaveis = ModelVariaeisCombustaoEstacionaria::get();

        return Inertia::render('VariaveisCombustaoEstacionaria/Index', [
            'items' => $variaveis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('VariaveisCombustaoEstacionaria/Create', [
            'registro' => null,
            'method' => 'post',
            'actionUrl' => route('variaveis_combustao_estacionaria.store')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'combustivel' => 'required|string|max:255',
            'nome_combustivel' => 'nullable|string|max:255',
            'unidade' => 'required|string|max:50',

            'poder_calorifico_inferior_GJ_t' => 'nullable|numeric',
            'densidade_kg_unidade' => 'nullable|numeric',

            'referencia' => 'nullable|string|max:255',

            'CO2_kg_TJ' => 'nullable|numeric',
            'fonte' => 'nullable|string|max:255',

            'CH4_kg_TJ' => 'nullable|numeric',
            'N2O_kg_TJ' => 'nullable|numeric',

            'CO2_kg_un_convertida' => 'nullable|numeric',
            'CH4_kg_un_convertida' => 'nullable|numeric',
            'N2O_kg_un_convertida' => 'nullable|numeric',

            'setor' => 'nullable|string|max:255',
            'tipo_combustivel' => 'nullable|string|max:255',
        ]);

        $variavel = ModelVariaeisCombustaoEstacionaria::create($validated);

        Log::info('Variável de combustão estacionária criada', [
            'id' => $variavel->id_variaveis_combustao,
            'usuario' => auth()->user()->name ?? 'sistema',
            'dados' => $validated
        ]);

        return redirect()
            ->route('variaveis_combustao_estacionaria')
            ->with('success', 'Registro cadastrado com sucesso!');

    } catch (Exception $e) {

        Log::error('Erro ao cadastrar variável de combustão estacionária', [
            'mensagem' => $e->getMessage(),
            'usuario' => auth()->user()->name ?? 'sistema'
        ]);

        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Falha ao cadastrar registro.');
    }
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $registro = ModelVariaeisCombustaoEstacionaria::findOrFail($id);

        // dd($registro);

        return Inertia::render('VariaveisCombustaoEstacionaria/Create', [
            'item' => $registro,
            'method' => 'put',
            'actionUrl' => route('variaveis_combustao_estacionaria.update', $id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            $validated = $request->validate([
                'combustivel' => 'required|string|max:255',
                'nome_combustivel' => 'nullable|string|max:255',
                'unidade' => 'required|string|max:50',

                'poder_calorifico_inferior_GJ_t' => 'nullable|numeric',
                'densidade_kg_unidade' => 'nullable|numeric',

                'referencia' => 'nullable|string|max:255',

                'CO2_kg_TJ' => 'nullable|numeric',
                'fonte' => 'nullable|string|max:255',

                'CH4_kg_TJ' => 'nullable|numeric',
                'N2O_kg_TJ' => 'nullable|numeric',

                'CO2_kg_un_convertida' => 'nullable|numeric',
                'CH4_kg_un_convertida' => 'nullable|numeric',
                'N2O_kg_un_convertida' => 'nullable|numeric',

                'setor' => 'nullable|string|max:255',
                'tipo_combustivel' => 'nullable|string|max:255',
            ]);

            $variavel = ModelVariaeisCombustaoEstacionaria::findOrFail($id);

            $variavel->update($validated);

            Log::info('Variável de combustão estacionária atualizada', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()
                ->route('variaveis_combustao_estacionaria')
                ->with('success', 'Registro atualizado com sucesso!');
        } catch (Exception $e) {

            Log::error('Erro ao atualizar variável de combustão estacionária', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Falha ao atualizar registro.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $variavel = ModelVariaeisCombustaoEstacionaria::findOrFail($id);
            $variavel->delete();

            Log::info('Variável energética excluída', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->route('variaveis_combustao_estacionaria')->with('success', 'Registro excluído com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao excluir variável energética', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Falha ao excluir registro.');
        }
    }
}
