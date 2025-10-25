<?php

namespace App\Http\Controllers;

use Exception;
use Inertia\Inertia;
use App\Models\ModelEscopo3Transporte;
use App\Models\ModelTiposCaminhoes;
use App\Models\ModelVariaveisEnergiasCombustiveis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DownstreamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $downstream = ModelEscopo3Transporte::join('tipos_caminhao', 'tipos_caminhao.id_tipo_caminhao', '=', 'escopo_3_transportes.id_veiculo')
            ->where('tipo', 'Downstream') // cuidado com maiúsculas/minúsculas
            ->select('escopo_3_transportes.*', 'tipos_caminhao.nome as nome_veiculo') // seleciona o que quiser
            ->get();

        return Inertia::render('Transporte/Downstream', [
            'items' => $downstream
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $veiculos = ModelTiposCaminhoes::get();

        return Inertia::render('Transporte/DownstreamCreate', [
            'veiculos' => $veiculos,
            'method' => 'post', // já que é create
            'actionUrl' => route('downstream.save'), // <— isso resolve
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validação básica
            $validated = $request->validate([
                'frotaRegistro' => 'required|string|max:255',
                'frotaDescricao' => 'required|string|max:255',
                'tipoVeiculo' => 'required|int',
                'distancia' => 'required|numeric|min:0',
                'carga' => 'required|numeric|min:0',
                'data' => 'required|date'
            ]);

            // Criação do registro
            $transporte = ModelEscopo3Transporte::create([
                'tipo' => 'Downstream', // fixo, conforme o título da página
                'tipo_transporte' => 'Rodoviário', // pode ajustar depois
                'tipo_calculo' => 3, // placeholder, se for calculado
                'frota' => $validated['frotaRegistro'],
                'descricao' => $validated['frotaDescricao'],
                'id_veiculo' => $validated['tipoVeiculo'],
                'distancia' => $validated['distancia'],
                'carga' => $validated['carga'],
                'data' => $validated['data'],
            ]);

            Log::info('Novo transporte cadastrado com sucesso.', [
                'id' => $transporte->id_transporte,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            // return Inertia::render('Transporte/Downstream', [
            //     'success' => 'Transporte - downstream cadastrado com sucesso!',
            // ]);

            return redirect()->route('downstream')->with('success', 'Transporte - downstream cadastrado com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao cadastrar transporte.', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
                'stack' => $e->getTraceAsString(),
                'dados' => $request->all(),
            ]);

            return redirect()->back()->with('error', 'Falha ao cadastrar transporte - downstream. Verifique os dados e tente novamente.');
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
        $registro = ModelEscopo3Transporte::findOrFail($id);

        $veiculos = ModelTiposCaminhoes::get();

        return Inertia::render('Transporte/DownstreamCreate', [
            'registro' => $registro,
            'veiculos' => $veiculos, // precisa passar isso para o form
            'method' => 'put',
            'actionUrl' => route('downstream.update', $id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'frotaRegistro' => 'required|string|max:255',
                'frotaDescricao' => 'required|string|max:255',
                'tipoVeiculo' => 'required|int',
                'distancia' => 'required|numeric|min:0',
                'carga' => 'required|numeric|min:0',
                'data' => 'required|date'
            ]);

            $transporte = ModelEscopo3Transporte::findOrFail($id);

            $transporte->update([
                'frota' => $validated['frotaRegistro'],
                'descricao' => $validated['frotaDescricao'],
                'tipo_veiculo' => $validated['tipoVeiculo'],
                'distancia' => $validated['distancia'],
                'carga' => $validated['carga'],
                'data' => $validated['data'],
            ]);

            Log::info('Transporte downstream atualizado', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()->route('downstream')->with('success', 'Registro atualizado com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao atualizar transporte downstream', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Falha ao atualizar registro.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $transporte = ModelEscopo3Transporte::findOrFail($id);
            $transporte->delete();

            Log::info('Transporte downstream excluído', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->route('downstream')->with('success', 'Registro excluído com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao excluir transporte downstream', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Falha ao excluir registro.');
        }
    }

    public function grafico()
    {
        try {
             return Inertia::render('Transporte/GraficoDownstream');
        } catch (Exception $e) {
            Log::error('Erro ao acessar transporte downsteam', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Falha ao acessar registro.');
        }
    }

    

    public function dados()
    {
        try {
            $upstream = ModelEscopo3Transporte::join('tipos_caminhao', 'tipos_caminhao.id_tipo_caminhao', '=', 'escopo_3_transportes.id_veiculo')
                ->join('tipos_caminhoes_analises', 'tipos_caminhoes_analises.id_veiculo', '=', 'escopo_3_transportes.id_veiculo')
                ->where('escopo_3_transportes.tipo', 'Downstream')
                ->select(
                    'escopo_3_transportes.*',
                    'tipos_caminhao.nome as nome_veiculo',
                    'tipos_caminhoes_analises.fator_emissao_defra_tkm',
                    'tipos_caminhoes_analises.fator_consumo_litro_tkm',
                    'tipos_caminhoes_analises.oleo_diesel_co2',
                    'tipos_caminhoes_analises.oleo_diesel_ch4',
                    'tipos_caminhoes_analises.oleo_diesel_n2o',
                    'tipos_caminhoes_analises.biodiesel_co2',
                    'tipos_caminhoes_analises.biodiesel_ch4',
                    'tipos_caminhoes_analises.biodiesel_n2o',
                    'tipos_caminhoes_analises.fator_emissao_defra_km',
                    'tipos_caminhoes_analises.fator_consumo_litro_km',
                    'tipos_caminhoes_analises.carga_media_t',
                    DB::raw("DATE_FORMAT(escopo_3_transportes.data, '%d/%m/%Y') as data_formatada")
                )
                ->orderBy('escopo_3_transportes.data', 'asc') // <--- ordena cronologicamente
                ->get();


            // Para cada registro, pegar o ano da coluna data e buscar a variável correspondente
            $upstream_com_variavel = $upstream->map(function ($item) {
                $ano = date('Y', strtotime($item->data));

                // Aqui você busca a variável daquele ano com o parâmetro "% biodiesel no diesel"
                $ano_variavel = ModelVariaveisEnergiasCombustiveis::where('ano', $ano)
                    ->where('parametro', 'like', '%biodiesel no diesel%')
                    ->get(); // pode ser ->first() se tiver só 1 registro

                // Adiciona no item do upstream
                $item->variavel = $ano_variavel;

                return $item;
            });

            $upstream_com_variavel = $upstream_com_variavel->map(function ($item) {
                // Pega a média anual da primeira variável (assumindo que sempre existe)
                $media_anual = isset($item->variavel[0]->media_anual)
                    ? (float) $item->variavel[0]->media_anual / 100 // transforma em decimal
                    : 0;

                $distancia = (float) $item->distancia;
                $carga = (float) $item->carga;

                // Calcula os novos campos
                $item->calc_oleo_diesel_co2 = $item->oleo_diesel_co2 * $distancia * $carga * (1 - $media_anual);
                $item->calc_oleo_diesel_ch4 = $item->oleo_diesel_ch4 * $distancia * $carga * (1 - $media_anual);
                $item->calc_oleo_diesel_n2o = $item->oleo_diesel_n2o * $distancia * $carga * (1 - $media_anual);

                $item->calc_biodiesel_co2 = $item->biodiesel_co2 * $distancia * $carga * ($media_anual);
                // $item->calc_biodiesel_co2p1 = $item->biodiesel_co2 * $distancia;
                // $item->calc_biodiesel_co2p2 = $item->calc_biodiesel_co2p1 * $carga;
                // $item->calc_biodiesel_co2p3 = $item->calc_biodiesel_co2p2 * ($media_anual);
                $item->calc_biodiesel_ch4 = $item->biodiesel_ch4 * $distancia * $carga * ($media_anual);
                $item->calc_biodiesel_n2o = $item->biodiesel_n2o * $distancia * $carga * ($media_anual);

                $item->calc_co2_gee = $item->calc_oleo_diesel_co2 / 1000;
                $item->calc_ch4_gee = $item->oleo_diesel_ch4 + $item->biodiesel_ch4 / 1000;
                $item->calc_n2o_gee = $item->oleo_diesel_n2o + $item->biodiesel_n2o / 1000;

                $item->calc_co2_equivalente = ($item->calc_co2_gee * 1) + ($item->calc_ch4_gee * 28) + ($item->calc_n2o_gee * 265);
                $item->calc_co2_biogenico = ($item->calc_biodiesel_co2 / 1000);

                return $item;
            });

            // Retorna JSON
            return response()->json($upstream_com_variavel);
        } catch (Exception $e) {
            Log::error('Erro ao excluir transporte upstream', [
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Falha ao excluir registro.');
        }
    }
}
