<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;
use App\Models\ModelTiposCaminhoesAnalises;
use App\Models\ModelTiposCaminhoes; // relacionamento com o caminhão
use Exception;

class TiposCaminhaoAnalisesController extends Controller
{
    public function index()
    {
        $analises = ModelTiposCaminhoesAnalises::with('veiculo')->get();

        return Inertia::render('TiposCaminhoesAnalises/Index', [
            'items' => $analises
        ]);
    }

    public function create()
    {
        $veiculos = ModelTiposCaminhoes::all(); // lista de caminhões pra dropdown
        return Inertia::render('TiposCaminhoesAnalises/Create', [
            'registro' => null,
            'veiculos' => $veiculos,
            'method' => 'post',
            'actionUrl' => route('tipos_caminhoes_analises.save')
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'id_veiculo' => 'required|exists:tipos_caminhao,id_tipo_caminhao',
                'fator_emissao_defra_tkm' => 'required|numeric',
                'fator_consumo_litro_tkm' => 'required|numeric',
                'oleo_diesel_co2' => 'required|numeric',
                'oleo_diesel_ch4' => 'required|numeric',
                'oleo_diesel_n2o' => 'required|numeric',
                'biodiesel_co2' => 'required|numeric',
                'biodiesel_ch4' => 'required|numeric',
                'biodiesel_n2o' => 'required|numeric',
                'fator_emissao_defra_km' => 'required|numeric',
                'fator_consumo_litro_km' => 'required|numeric',
                'carga_media_t' => 'required|numeric',
            ]);

            $analise = ModelTiposCaminhoesAnalises::create($validated);

            Log::info('Nova análise cadastrada', [
                'id' => $analise->id_tipo_analise,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()
                ->route('tipos_caminhoes_analises')
                ->with('success', 'Análise cadastrada com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao cadastrar análise', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $request->all(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao cadastrar análise. Verifique os dados.');
        }
    }

    public function edit(string $id)
    {
        $registro = ModelTiposCaminhoesAnalises::findOrFail($id);
        $veiculos = ModelTiposCaminhoes::all();

        return Inertia::render('TiposCaminhoesAnalises/Create', [
            'registro' => $registro,
            'veiculos' => $veiculos,
            'method' => 'put',
            'actionUrl' => route('tipos_caminhoes_analises.update', $id)
        ]);
    }

    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'id_veiculo' => 'required|exists:tipos_caminhao,id_tipo_caminhao',
                'fator_emissao_defra_tkm' => 'required|numeric',
                'fator_consumo_litro_tkm' => 'required|numeric',
                'oleo_diesel_co2' => 'required|numeric',
                'oleo_diesel_ch4' => 'required|numeric',
                'oleo_diesel_n2o' => 'required|numeric',
                'biodiesel_co2' => 'required|numeric',
                'biodiesel_ch4' => 'required|numeric',
                'biodiesel_n2o' => 'required|numeric',
                'fator_emissao_defra_km' => 'required|numeric',
                'fator_consumo_litro_km' => 'required|numeric',
                'carga_media_t' => 'required|numeric',
            ]);

            $analise = ModelTiposCaminhoesAnalises::findOrFail($id);
            $analise->update($validated);

            Log::info('Análise atualizada', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()
                ->route('tipos_caminhoes_analises')
                ->with('success', 'Análise atualizada com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao atualizar análise', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao atualizar análise.');
        }
    }

    public function destroy(string $id)
    {
        try {
            $analise = ModelTiposCaminhoesAnalises::findOrFail($id);
            $analise->delete();

            Log::info('Análise excluída', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->route('tipos_caminhoes_analises')
                ->with('success', 'Análise excluída com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao excluir análise', [
                'id' => $id,
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()
                ->back()
                ->with('error', 'Falha ao excluir análise.');
        }
    }
}
