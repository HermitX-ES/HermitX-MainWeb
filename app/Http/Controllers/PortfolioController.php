<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('pages.portfolio.index', [
            'projects' => Portfolio::active()->with('media')->paginate(9),
        ]);
    }

    public function show(string $locale, string $slug)
    {
        $project = Portfolio::active()
            ->where('slug', $slug)
            ->with('media')
            ->firstOrFail();

        return view('pages.portfolio.show', compact('project'));
    }
}
