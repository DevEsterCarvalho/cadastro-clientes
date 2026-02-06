<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Demand;

class ReportController extends Controller
{
    public function monthlyReport($clientId, Request $request)
    {
        $month = $request->query('month'); 

        if (!$month || !preg_match('/^\d{4}-\d{2}$/', $month)) {
            return response()->json(['error' => 'Parâmetro month inválido'], 400);
        }

        $year = substr($month, 0, 4);
        $monthNum = substr($month, 5, 2);

        $demands = Demand::where('client_id', $clientId)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $monthNum)
            ->get();

        return response()->json($demands);
    }
}


