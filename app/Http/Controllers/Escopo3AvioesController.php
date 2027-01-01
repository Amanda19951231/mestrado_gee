<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\ModelAvioes;
use App\Models\ModelEscopo3Aviao;
use App\Models\ModelPotencialGases;
use App\Models\ModelSetores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpParser\Node\Expr\AssignOp\Mod;
use Illuminate\Support\Facades\DB;

class Escopo3AvioesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $avioes = ModelEscopo3Aviao::join('avioes', 'avioes.id_aviao', '=', 'escopo_3_avioes.id_aviao')
            ->join('setores', 'setores.id_setor', '=', 'escopo_3_avioes.id_setor')
            ->select(
                'escopo_3_avioes.*',
                'avioes.descricao as a_descricao',
                'setores.*'
            )
            ->get();

        return Inertia::render('Avioes/Index', [
            'avioes' => $avioes
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $avioes = ModelAvioes::where('tipo', 'civil')->get();

        $setores = ModelSetores::all();
        return Inertia::render('Avioes/Create', [
            'avioes' => $avioes,
            'setores' => $setores,
            'registro' => null,
            'method' => 'post',
            'actionUrl' => route('avioes.save')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'data' => 'required|date',
                'id_setor' => 'required|exists:setores,id_setor',
                'id_aviao' => 'required|exists:avioes,id_aviao',
                'registro' => 'required|string|max:255',
                'descricao' => 'required|string|max:255',
                'n_passageiro' => 'required|integer|max:255',
                'km' => 'required|integer|max:255',
            ]);

            $dados = ModelEscopo3Aviao::create($validated);

            Log::info('Novo voo cadastrado', [
                'id' => $dados->id_escopo_aviao,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $dados
            ]);

            return redirect()->route('avioes')->with('success', 'Registro de voo criado com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao cadastrar voo', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
                'stack' => $e->getTraceAsString(),
                'dados' => $request->all(),
            ]);

            return redirect()->back()->with('error', 'Erro ao criar registro de voo.');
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
        $avioes = ModelAvioes::where('tipo', 'civil')->get();
        $setores = ModelSetores::all();
        $registro = ModelEscopo3Aviao::findOrFail($id);

        return Inertia::render('Avioes/Create', [
            'avioes' => $avioes,
            'setores' => $setores,
            'registro' => $registro,
            'method' => 'put',
            'actionUrl' => route('avioes.update', ['id' => $id])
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
                'data' => 'required|date',
                'id_setor' => 'required|exists:setores,id_setor',
                'id_aviao' => 'required|exists:avioes,id_aviao',
                'registro' => 'required|string|max:255',
                'descricao' => 'required|string|max:255',
                'n_passageiro' => 'required|integer|max:255',
                'km' => 'required|integer|max:255',
            ]);

            $registro = ModelEscopo3Aviao::findOrFail($id);
            $registro->update($validated);

            Log::info('Registro de voo atualizado', [
                'id' => $registro->id_escopo_aviao,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()->route('avioes')->with('success', 'Registro de voo atualizado com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar registro de voo', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
                'stack' => $e->getTraceAsString(),
                'dados' => $request->all(),
            ]);

            return redirect()->back()->with('error', 'Erro ao atualizar registro de voo.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $registro = ModelEscopo3Aviao::findOrFail($id);
            $registro->delete();

            Log::info('Registro de voo excluído', [
                'id' => $registro->id_escopo_aviao,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $registro
            ]);

            return redirect()->route('avioes')->with('success', 'Registro de voo excluído com sucesso.');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir registro de voo', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
                'stack' => $e->getTraceAsString(),
                'dados' => ['id' => $id],
            ]);

            return redirect()->back()->with('error', 'Erro ao excluir registro de voo.');
        }
    }

    public function grafico()
    {
        try {
            return Inertia::render('Avioes/Grafico');
        } catch (\Exception $e) {
            Log::error('Erro ao acessar viagens de negócios na parte civil - relatório', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Falha ao acessar registro.');
        }
    }

   public function dados()
{
    try {
        // Seleciona campos evitando colisão de nomes entre tabelas
        $avioes = ModelEscopo3Aviao::join('avioes', 'avioes.id_aviao', '=', 'escopo_3_avioes.id_aviao')
            ->join('setores', 'setores.id_setor', '=', 'escopo_3_avioes.id_setor')
            ->select(
                'escopo_3_avioes.*',
                'avioes.*',
                'setores.setor as setor_nome'
            )
            ->where('tipo', 'civil')
            ->get();

        // Busca os GWPs (fallback para 1 se não encontrado)
        $co2 = ModelPotencialGases::where('sigla', 'CO2')->first();
        $ch4 = ModelPotencialGases::where('sigla', 'CH4')->first();
        $n2o = ModelPotencialGases::where('sigla', 'N2O')->first();

        $gwp_co2 = isset($co2->gwp) ? floatval($co2->gwp) : 1.0;
        $gwp_ch4 = isset($ch4->gwp) ? floatval($ch4->gwp) : 1.0;
        $gwp_n2o = isset($n2o->gwp) ? floatval($n2o->gwp) : 1.0;

        $total_co2e_global = 0.0;

        foreach ($avioes as $aviao) {
            // Normaliza valores (fallbacks seguros)
            $acrescimo = $aviao->acrescimo_percentual/100; // ex: 0.10 para +10%
            $n_passageiro = $aviao->n_passageiro;
            $km = $aviao->km;

            $fator_co2 = $aviao->convertido_emissao_co2; // unidade esperada: g/passenger.km ou similar
            $fator_ch4 = $aviao->convertido_emissao_ch4;
            $fator_n2o = $aviao->convertido_emissao_n2o;

            // Emissões por tipo (conversão /1000 — por exemplo g -> kg, ajustar se sua unidade for outra)
            $emissao_co2 = ((((1 + $acrescimo) * ($n_passageiro * $km)) * $fator_co2) / 1000);
            $emissao_co21 = (1 + $acrescimo);
            $emissao_co22 = ($n_passageiro * $km);
            $emissao_co22b = $emissao_co22 * $fator_co2;
            $emissao_co23 = ($emissao_co21 * ($emissao_co22 * $fator_co2));
            $emissao_co24 = ($emissao_co23) / 1000;
            $emissao_co2 = ((((1 + $acrescimo) * ($n_passageiro * $km)) * $fator_co2) / 1000);
            $emissao_ch4 = ((((1 + $acrescimo) * ($n_passageiro * $km)) * $fator_ch4) / 1000);
            $emissao_n2o = ((((1 + $acrescimo) * ($n_passageiro * $km)) * $fator_n2o) / 1000);

            // Converte para CO2e usando GWP
            $total_co2e = ($emissao_co2 * $gwp_co2) + ($emissao_ch4 * $gwp_ch4) + ($emissao_n2o * $gwp_n2o);

            // Anexa valores calculados ao objeto (facilita retorno e consumo no front)
            $aviao->percentual = $acrescimo;
            $aviao->emissao_co2 = round($emissao_co2, 4);
            // $aviao->emissao_co21 = round($emissao_co21, 4);
            // $aviao->emissao_co22 = round($emissao_co22, 4);
            // $aviao->emissao_co22b = round($emissao_co22b, 4);
            // $aviao->emissao_co23 = round($emissao_co23, 4);
            // $aviao->emissao_co24 = round($emissao_co24, 4);
            $aviao->emissao_ch4 = round($emissao_ch4, 6);
            $aviao->emissao_n2o = round($emissao_n2o, 6);
            $aviao->total_co2e = round($total_co2e, 4);

            $total_co2e_global += $total_co2e;
        }

        // Retorna JSON com os registros e total agregado
        return response()->json([
            'data' => $avioes,
            'total_co2e' => round($total_co2e_global, 4)
        ]);
    } catch (\Exception $e) {
        Log::error('Erro ao calcular emissões', [
            'erro' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'usuario' => auth()->user()->name ?? 'sistema'
        ]);

        return response()->json([
            'error' => 'Falha ao calcular emissões'
        ], 500);
    }
}

}
