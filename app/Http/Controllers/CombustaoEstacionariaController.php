<?php

namespace App\Http\Controllers;

use App\Models\ModelVariaeisCombustaoEstacionaria;
use App\Models\ModelVariaveisEnergiasCombustiveis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Exception;
use App\Models\ModelCombustaoEstacionaria;
use App\Models\ModelListaCombustiveis;

class CombustaoEstacionariaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $variaveis = ModelCombustaoEstacionaria::join('lista_combustiveis', 'combustao_estacionaria.id_combustivel', '=', 'lista_combustiveis.id_combustivel')
            ->orderBy('data', 'desc')->get();

        // dd($variaveis);

        return Inertia::render('CombustaoEstacionaria/Index', [
            'combustoes' => $variaveis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos_combustiveis = ModelListaCombustiveis::orderBy('combustivel', 'asc')->get();

        // dd($tipos_combustiveis);

        return Inertia::render('CombustaoEstacionaria/Create', [
            'registro' => null,
            'method' => 'post',
            'actionUrl' => route('combustao_estacionaria.store'),
            'tipos_combustiveis' => $tipos_combustiveis,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'descricao' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

                'data' => [
                    'required',
                    'date',
                ],

                'id_combustivel' => [
                    'required',
                    'exists:lista_combustiveis,id_combustivel',
                ],

                'registro_fonte' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'quantidade' => [
                    'required',
                    'numeric',
                    'min:0',
                ],
            ]);

            $registro = ModelCombustaoEstacionaria::create($validated);

            Log::info('Registro de combustão estacionária criado', [
                'id' => $registro->id_combustao_estacionaria,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated,
            ]);

            return redirect()
                ->route('combustao_estacionaria')
                ->with(
                    'success',
                    'Registro de combustão estacionária cadastrado com sucesso!'
                );
        } catch (Exception $e) {

            Log::error('Erro ao cadastrar combustão estacionária', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Falha ao cadastrar o registro.'
                );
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
        $registro = ModelCombustaoEstacionaria::findOrFail($id);
        $tipos_combustiveis = ModelListaCombustiveis::orderBy('combustivel', 'asc')->get();

        return Inertia::render('CombustaoEstacionaria/Create', [
            'registro' => $registro,
            'method' => 'put',
            'actionUrl' => route('combustao_estacionaria.update', $id),
            'tipos_combustiveis' => $tipos_combustiveis,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            $validated = $request->validate([
                'descricao' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

                'data' => [
                    'required',
                    'date',
                ],

                'id_combustivel' => [
                    'required',
                    'exists:lista_combustiveis,id_combustivel',
                ],

                'registro_fonte' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'quantidade' => [
                    'required',
                    'numeric',
                    'min:0',
                ],
            ]);

            $registro = ModelCombustaoEstacionaria::findOrFail($id);

            $registro->update($validated);

            Log::info('Registro de combustão estacionária atualizado', [
                'id' => $registro->id_combustao_estacionaria,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated,
            ]);

            return redirect()
                ->route('combustao_estacionaria')
                ->with(
                    'success',
                    'Registro de combustão estacionária atualizado com sucesso!'
                );
        } catch (Exception $e) {

            Log::error('Erro ao atualizar combustão estacionária', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Falha ao atualizar o registro.'
                );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $variavel = ModelCombustaoEstacionaria::findOrFail($id);
            $variavel->delete();

            Log::info('Variável energética excluída', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->route('combustao_estacionaria')->with('success', 'Registro excluído com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao excluir variável energética', [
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
            return Inertia::render('CombustaoEstacionaria/Grafico');
        } catch (Exception $e) {
            Log::error('Erro ao acessar gráfico de combustão estacionária', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Falha ao acessar registro.');
        }
    }

    public function dados()
    {
        try {
            $combustao_estacionaria = ModelCombustaoEstacionaria::join(
                    'lista_combustiveis',
                    'combustao_estacionaria.id_combustivel',
                    '=',
                    'lista_combustiveis.id_combustivel'
                )
                ->orderBy('data', 'asc')
                ->get();


            // Para cada registro, pegar o ano da coluna data
            // e buscar a variável correspondente ao combustível
            $combustao_estacionaria_com_variavel = $combustao_estacionaria->map(function ($item) {

                $ano = date('Y', strtotime($item->data));

                // Gasolina → % etanol na gasolina
                if ($item->combustivel === 'Gasolina Automotiva (comercial)') {
                    $variavel = ModelVariaveisEnergiasCombustiveis::where('ano', $ano)
                        ->where('parametro', 'like', '%etanol na gasolina%')
                        ->first();
                // Diesel → % biodiesel no diesel
                } elseif ($item->combustivel === 'Óleo Diesel (comercial)') {
                    $variavel = ModelVariaveisEnergiasCombustiveis::where('ano', $ano)
                        ->where('parametro', 'like', '%biodiesel no diesel%')
                        ->first();
                } else {
                    $variavel = null;
                }

                // Se encontrou a variável, usa media_anual.
                // Caso contrário, mantém a quantidade original.
                if ($variavel && $variavel->media_anual !== null) {
                    $item->variavel = $variavel->media_anual;
                } else {
                    $item->variavel = $item->quantidade;
                }

                return $item;
            });

            dd($combustao_estacionaria_com_variavel);

            $combustao_estacionaria_com_variavel = $combustao_estacionaria_com_variavel->map(function ($item) {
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
            return response()->json($combustao_estacionaria_com_variavel);
        } catch (Exception $e) {
            Log::error('Erro ao excluir transporte upstream', [
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->back()->with('error', 'Falha ao excluir registro.');
        }
    }
}
