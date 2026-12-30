<?php

namespace App\Http\Controllers;

use App\Models\SiteInfo;
use Illuminate\Http\Request;

class SiteInfoController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'siteName' => 'required|string|max:255',
            'siteDescription' => 'required|string|max:1000',
            'siteUrlName' => 'required|string|max:1000',
            'siteListPlugins' => 'required|string|max:1000',
            'siteType' => 'required|string|max:255',
            'siteTheme' => 'required|string|max:255',
            'siteEditor' => 'required|string|max:255',
        ]);

        try {
            // Sauvegarde les données dans la base de données
            SiteInfo::create($validatedData + ['user_id' => $request->user()->id]);

            return response()->json([
                'success' => true,
                'siteName' => $validatedData['siteName'],
                'siteDescription' => $validatedData['siteDescription'],
                'siteUrlName' => $validatedData['siteUrlName'],
                'siteListPlugins' => $validatedData['siteListPlugins'],
                'siteType' => $validatedData['siteType'],
                'siteTheme' => $validatedData['siteTheme'],
                'siteEditor' => $validatedData['siteEditor'],
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'error' => 'Impossible d\'enregistrer les informations du site.',
            ], 500);
        }
    }

    public function deleteSiteInfo(Request $request)
    {
        $siteName = $request->input('siteName');

        SiteInfo::where('user_id', $request->user()->id)
            ->where('siteName', $siteName)
            ->delete();

        return response()->json(['success' => true]);
    }

    public function getSiteInfo(Request $request)
    {
        $siteInfo = SiteInfo::where('user_id', $request->user()->id)->latest()->first();

        return response()->json([
            'success' => true,
            'siteInfo' => $siteInfo,
        ]);
    }
}
