<?php

namespace App\Http\Controllers;

use App\Models\ModelFugitivasKyoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Exception;

class FugitivasKyotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $variaveis = ModelFugitivasKyoto::orderBy('ano', 'desc')->get();

        return Inertia::render('FugitivasKyoto/Index', [
            // 'items' => $variaveis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('FugitivasKyoto/Create', [
            'registro' => null,
            'method' => 'post',
            'actionUrl' => route('fugitivas_nao_kyoto.store')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'ano' => 'required|integer|min:1900|max:2100',
                'parametro' => 'required|string|max:255',
                'unidade' => 'required|string|max:50',
                'jan' => 'nullable|numeric',
                'fev' => 'nullable|numeric',
                'mar' => 'nullable|numeric',
                'abr' => 'nullable|numeric',
                'mai' => 'nullable|numeric',
                'jun' => 'nullable|numeric',
                'jul' => 'nullable|numeric',
                'ago' => 'nullable|numeric',
                'set' => 'nullable|numeric',
                'out' => 'nullable|numeric',
                'nov' => 'nullable|numeric',
                'dez' => 'nullable|numeric',
                'media_anual' => 'nullable|numeric'
            ]);

            $variavel = ModelFugitivasKyoto::create($validated);

            Log::info('Nova variável criada', [
                'id' => $variavel->id_variaveis,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            return redirect()->route('fugitivas_nao_kyoto.index')->with('success', 'Registro cadastrado com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao cadastrar variável energética', [
                'mensagem' => $e->getMessage(),
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Falha ao cadastrar variável. Verifique os dados.');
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
        $registro = ModelFugitivasKyoto::findOrFail($id);

        return Inertia::render('FugitivasKyoto/Create', [
            'registro' => $registro,
            'method' => 'put',
            'actionUrl' => route('fugitivas_nao_kyoto.update', $id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'ano' => 'required|integer|min:1900|max:2100',
                'parametro' => 'required|string|max:255',
                'unidade' => 'required|string|max:50',
                'jan' => 'nullable|numeric',
                'fev' => 'nullable|numeric',
                'mar' => 'nullable|numeric',
                'abr' => 'nullable|numeric',
                'mai' => 'nullable|numeric',
                'jun' => 'nullable|numeric',
                'jul' => 'nullable|numeric',
                'ago' => 'nullable|numeric',
                'set' => 'nullable|numeric',
                'out' => 'nullable|numeric',
                'nov' => 'nullable|numeric',
                'dez' => 'nullable|numeric',
                'media_anual' => 'nullable|numeric'
            ]);

            $variavel = ModelFugitivasKyoto::findOrFail($id);
            $variavel->update($validated);

            Log::info('Variável energética atualizada', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema',
                'dados' => $validated
            ]);

            
            return redirect()->route('fugitivas_nao_kyoto.index')->with('success', 'Registro atualizado com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao atualizar variável energética', [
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
            $variavel = ModelFugitivasKyoto::findOrFail($id);
            $variavel->delete();

            Log::info('Variável energética excluída', [
                'id' => $id,
                'usuario' => auth()->user()->name ?? 'sistema'
            ]);

            return redirect()->route('fugitivas_nao_kyoto.index')->with('success', 'Registro excluído com sucesso!');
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
