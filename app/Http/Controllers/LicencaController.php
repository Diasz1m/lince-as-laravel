<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LicencaController extends Controller
{
    private function empresa(Request $request): Empresa
    {
        // A empresa vem do usuário autenticado, nunca do corpo da requisição.
        return Empresa::findOrFail($request->user()->empresa_id);
    }

    private function validar(Request $request, Empresa $empresa, ?int $ignorarId = null): array
    {
        return $request->validate([
            'empresa_id' => ['prohibited'],
            'numero' => ['required', 'string', 'max:100',
                Rule::unique('licencas', 'numero')
                    ->where('empresa_id', $empresa->id)->ignore($ignorarId)],
            'orgao' => ['required', 'string', 'max:100'],
            'validade' => ['required', 'date_format:Y-m-d'],
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->empresa($request)->licencas()->orderBy('id')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $empresa = $this->empresa($request);
        $licenca = $empresa->licencas()->create($this->validar($request, $empresa));
        return response()->json($licenca, 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $empresa = $this->empresa($request);
        $licenca = $empresa->licencas()->findOrFail($id);
        $licenca->update($this->validar($request, $empresa, $licenca->id));
        return response()->json($licenca);
    }
}
