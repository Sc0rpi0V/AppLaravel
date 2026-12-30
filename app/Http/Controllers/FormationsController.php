<?php

namespace App\Http\Controllers;

use App\Models\Formations;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FormationsController extends Controller
{
    public const CATEGORY_LABELS = [
        'analytics' => 'Mesure d\'audience',
        'development' => 'Développement',
        'ecommerce' => 'E-commerce',
        'gutenberg' => 'Gutenberg',
        'install' => 'Prise en main',
        'media' => 'Médias',
        'multilingual' => 'Multilingue',
        'performance' => 'Performance',
        'security' => 'Sécurité',
        'seo' => 'SEO',
        'user-management' => 'Utilisateurs',
        'woocommerce' => 'WooCommerce',
    ];

    /**
     * Catalogue public, filtrable par catégorie (?category=seo,security).
     */
    public function formation(Request $request): View
    {
        $selected = array_values(array_filter(explode(',', (string) $request->query('category', ''))));

        $formations = Formations::active()
            ->when($selected, fn ($query) => $query->whereIn('category', $selected))
            ->orderBy('title')
            ->get();

        $ownedIds = $request->user()?->formations()->pluck('formations.id')->all() ?? [];

        return view('services.formation', [
            'formations' => $formations,
            'categories' => Formations::active()->distinct()->orderBy('category')->pluck('category'),
            'selected' => $selected,
            'ownedIds' => $ownedIds,
            'labels' => self::CATEGORY_LABELS,
        ]);
    }

    /**
     * Formations achetées par l'utilisateur connecté.
     */
    public function dashboardUser(Request $request): View
    {
        $formations = $request->user()->formations()->orderByPivot('created_at', 'desc')->get();

        return view('formations', compact('formations'));
    }
}
