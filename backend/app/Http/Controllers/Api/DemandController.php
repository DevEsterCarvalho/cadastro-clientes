<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Demand;

class DemandController extends Controller
{
    public function index()
    {
        return Demand::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string',
            'priority' => 'required|string',
            'sector' => 'required|string',
            'responsible' => 'required|string',
            'tester' => 'required|string',
            'detailed_description' => 'required|string',
            'estimated_time' => 'required|integer',
        ]);

        $demand = Demand::create($data);

        return response()->json($demand, 201);
    }

    public function update(Request $request, $id)
    {
        $demand = Demand::findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|string',
            'priority' => 'sometimes|string',
            'sector' => 'sometimes|string',
            'responsible' => 'sometimes|string',
            'tester' => 'sometimes|string',
            'detailed_description' => 'sometimes|string',
            'estimated_time' => 'sometimes|integer',
        ]);

        $demand->update($data);

        return response()->json($demand);
    }

    public function updateStatus(Request $request, $id)
    {
        $demand = Demand::findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:Backlog,Autorização,Fila,Em desenvolvimento,Teste,Deploy,Concluído',
        ]);

        $demand->update($data);

        return response()->json($demand);
    }

    public function destroy($id)
{
    $demand = Demand::findOrFail($id);
    $demand->delete();

    return response()->json(['message' => 'Demanda excluída com sucesso'], 204);
}
}
