<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    //get de clientes, buscando todos os clientes para alimentar a lista de clientes no front
    public function index()
    {
        return Client::all();
    }

    //post de clientes, criando clientes e retornando ao ffront o cliente pronto
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
        ]);

        $client = Client::create($data);

        return response()->json($client, 201);
    }

    //put de clientes {id}, editando nome e email de um cliente
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $data = $request->validate([
            'name'  => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:clients,email,' . $id,
        ]);

        $client->update($data);

        return response()->json($client);
    }

    public function destroy($id)
{   
    $client = Client::findOrFail($id);
    $client->delete();

    return response()->json(['message' => 'Cliente excluído com sucesso'], 204);
}
}
