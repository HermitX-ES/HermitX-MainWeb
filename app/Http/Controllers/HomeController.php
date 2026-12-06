<?php
// ═══════════════════════════════════════════════════════════
//  HomeController
// ═══════════════════════════════════════════════════════════
namespace App\Http\Controllers;


use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home.index', [
            'featuredProducts' => Product::active()->featured()->with('media')->take(4)->get(),
            'featuredModules'  => Product::active()->featured()->whereHas('docSections')->with('media')->take(3)->get(),
            'featuredProjects' => Portfolio::active()->featured()->with('media')->take(3)->get(),
            'latestPosts'      => Post::active()->latest('published_at')->take(3)->get(),
            'statsProducts'    => Product::active()->count(),
            'statsProjects'    => Portfolio::active()->count(),
        ]);
    }
}
