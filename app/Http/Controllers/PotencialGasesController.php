<?php

namespace App\Http\Controllers;

use App\Models\ModelPotencialGases;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class PotencialGasesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Listar todos os registros de potencial de gases de efeito estufa - variaveis GEE
        $potencialGases = ModelPotencialGases::all();
        return Inertia::render('PotencialGases/Index', [
            'potencialGases' => $potencialGases
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return Inertia::render('PotencialGases/Create',[            
            'registro' => null,
            'method' => 'post',
            'actionUrl' => route('potencial_gases.save'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {

            $validated = $request->validate([
                'gas' => 'required|string|max:255',
                'sigla' => 'required|string|max:50',
                'tipo' => 'required|string|max:100',
                'gwp' => 'required|numeric',
                'referencial' => 'required|string|max:255',
            ]);

            $potencial = ModelPotencialGases::create([
                'gas' => $validated['gas'],
                'sigla' => $validated['sigla'],
                'tipo' => $validated['tipo'],
                'gwp' => $validated['gwp'],
                'referencial' => $validated['referencial'],
            ]);

            Log::info('Potencial de gás criado com sucesso', [
                'descricao' => $potencial,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->route('potencial_gases')->with('success', 'Potencial de gás criado com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao criar potencial de gás', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);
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
        //
        $potencialGases = ModelPotencialGases::find($id);
        return Inertia::render('PotencialGases/Create', [
            'registro' => $potencialGases,
            'method' => 'put',
            'actionUrl' => route('potencial_gases.update', $id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {
            $validated = $request->validate([
                'gas' => 'required|string|max:255',
                'sigla' => 'required|string|max:50',
                'tipo' => 'required|string|max:100',
                'gwp' => 'required|numeric',
                'referencial' => 'required|string|max:255',
            ]);

            $potencial = ModelPotencialGases::find($id);
            $potencial->update([
                'gas' => $validated['gas'],
                'sigla' => $validated['sigla'],
                'tipo' => $validated['tipo'],
                'gwp' => $validated['gwp'],
                'referencial' => $validated['referencial'],
            ]);

            Log::info('Potencial de gás atualizado com sucesso', [
                'descricao' => $potencial,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->route('potencial_gases')->with('success', 'Potencial de gás atualizado com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar potencial de gás', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $potencial = ModelPotencialGases::find($id);
            if ($potencial) {
                $potencial->delete();
                Log::info('Potencial de gás excluído com sucesso', [
                    'descricao' => $potencial,
                    'usuario' => auth()->user()->name ?? 'sistema'
                ]);
            }
            return redirect()->route('potencial_gases')->with('success', 'Potencial de gás excluído com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir potencial de gás', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);
            return redirect()->route('potencial_gases')->with('error', 'Erro ao excluir potencial de gás.');
        }
    }
}
