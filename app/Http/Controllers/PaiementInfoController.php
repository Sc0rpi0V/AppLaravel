<?php

namespace App\Http\Controllers;

use App\Models\PaiementInfo;
use App\Rules\ValidBic;
use App\Rules\ValidIban;
use Illuminate\Http\Request;

class PaiementInfoController extends Controller
{
    public function store(Request $request)
    {
        $paiementData = $request->validate([
            'iban' => ['required', 'string', 'max:34', new ValidIban],
            'bic' => ['required', 'string', 'max:11', new ValidBic],
            'bankName' => 'required|string|max:255',
            'addressBank' => 'required|string|max:255',
        ]);

        try {
            $paiementData['user_id'] = $request->user()->id;

            PaiementInfo::create($paiementData);

            return response()->json([
                'success' => true,
                'iban' => $paiementData['iban'],
                'bankName' => $paiementData['bankName'],
                'bic' => $paiementData['bic'],
                'addressBank' => $paiementData['addressBank'],
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'error' => 'Impossible d\'enregistrer les informations bancaires.',
            ], 500);
        }
    }

    public function deletePaiementInfo(Request $request)
    {
        $infoIban = $request->input('iban');

        PaiementInfo::where('user_id', $request->user()->id)
            ->where('iban', $infoIban)
            ->delete();

        return response()->json(['success' => true]);
    }

    public function getPaiementInfo(Request $request)
    {
        $paiementInfo = PaiementInfo::where('user_id', $request->user()->id)->latest()->first();

        return response()->json([
            'success' => true,
            'paiementInfo' => $paiementInfo,
        ]);
    }
}
