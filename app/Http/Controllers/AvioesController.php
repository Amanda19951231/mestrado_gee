<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\ModelAvioes;
use App\Models\ModelPotencialGases;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpParser\Node\Expr\AssignOp\Mod;
use Illuminate\Support\Facades\DB;

class AvioesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tipo = $request->get('tipo', 'civil'); // default civil

        $fatores_avioes = ModelAvioes::where('tipo', $tipo)->get();

        return Inertia::render('VariaveisAvioes/Index', [
            'fatores_avioes' => $fatores_avioes,
            'tipo' => $tipo
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        $tipo = $request->get('tipo', 'civil'); // default civil
        return Inertia::render('VariaveisAvioes/Create', [
            'registro' => null,
            'method' => 'post',
            'actionUrl' => route('variaveis_avioes.save'),
            'tipo' => $tipo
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
                'descricao' => 'required|string|max:255',
                'tipo' => 'required|string|in:civil,carga',
                'acrescimo_percentual' => 'required|numeric',
                'fator_emissao_co2' => 'required|numeric',
                'fator_emissao_ch4' => 'required|numeric',
                'fator_emissao_n2o' => 'required|numeric',
            ]);

            $co2 = ModelPotencialGases::where('sigla', 'CO2')->first();
            $ch4 = ModelPotencialGases::where('sigla', 'CH4')->first();
            $n2o = ModelPotencialGases::where('sigla', 'N2O')->first();

            $aviao = ModelAvioes::create([
                'descricao' => $validated['descricao'],
                'tipo' => $validated['tipo'],
                'acrescimo_percentual' => $validated['acrescimo_percentual'],
                'fator_emissao_co2' => $validated['fator_emissao_co2'],
                'fator_emissao_ch4' => $validated['fator_emissao_ch4'],
                'fator_emissao_n2o' => $validated['fator_emissao_n2o'],
                'convertido_emissao_co2' => (($validated['fator_emissao_co2'] / $co2->gwp) / 1.08),
                'convertido_emissao_ch4' => (($validated['fator_emissao_ch4'] / $ch4->gwp) / 1.08),
                'convertido_emissao_n2o' => (($validated['fator_emissao_n2o'] / $n2o->gwp) / 1.08),
            ]);

            Log::info('Fator de emissão de avião criado com sucesso', [
                'descricao' => $aviao,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->route('variaveis_avioes', ['tipo' => $validated['tipo']])->with('success', 'Fator de emissão de avião criado com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao criar fator de emissão de avião', [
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
        $aviao = ModelAvioes::findOrFail($id);

        return Inertia::render('VariaveisAvioes/Create', [
            'registro' => $aviao,
            'method' => 'put',
            'actionUrl' => route('variaveis_avioes.update', $id),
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
                'descricao' => 'required|string|max:255',
                'acrescimo_percentual' => 'required|numeric',
                'fator_emissao_co2' => 'required|numeric',
                'fator_emissao_ch4' => 'required|numeric',
                'fator_emissao_n2o' => 'required|numeric',
            ]);

            $co2 = ModelPotencialGases::where('sigla', 'CO2')->first();
            $ch4 = ModelPotencialGases::where('sigla', 'CH4')->first();
            $n2o = ModelPotencialGases::where('sigla', 'N2O')->first();

            $aviao = ModelAvioes::findOrFail($id);
            $aviao->update([
                'descricao' => $validated['descricao'],
                'acrescimo_percentual' => $validated['acrescimo_percentual'],
                'fator_emissao_co2' => $validated['fator_emissao_co2'],
                'fator_emissao_ch4' => $validated['fator_emissao_ch4'],
                'fator_emissao_n2o' => $validated['fator_emissao_n2o'],
                'convertido_emissao_co2' => (($validated['fator_emissao_co2'] / $co2->gwp) / 1.08),
                'convertido_emissao_ch4' => (($validated['fator_emissao_ch4'] / $ch4->gwp) / 1.08),
                'convertido_emissao_n2o' => (($validated['fator_emissao_n2o'] / $n2o->gwp) / 1.08),
            ]);

            Log::info('Fator de emissão de avião atualizado com sucesso', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->route('variaveis_avioes', ['tipo' => $aviao->tipo])->with('success', 'Fator de emissão de avião atualizado com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar fator de emissão de avião ', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Erro ao atualizar fator de emissão de avião.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $aviao = ModelAvioes::findOrFail($id);
            $aviao->delete();

            Log::info('Fator de emissão de avião deletado com sucesso', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('success', 'Fator de emissão de avião deletado com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir varíavel', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);
        }
    }
}
