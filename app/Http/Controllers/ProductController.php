<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['category', 'media']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        return view('pages.products.index', [
            'products'   => $query->orderBy('order')->paginate(12),
            'categories' => Category::active()->get(),
            'current'    => $request->category,
        ]);
    }

    public function show(string $locale, string $slug)
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with(['sections', 'media', 'category'])
            ->firstOrFail();

        $purchaseLinks = $product->purchaseLinksFor($locale);

        return view('pages.products.show', compact('product', 'purchaseLinks'));
    }

    public function docs(string $locale, string $slug)
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with([
                'docSections' => fn($q) => $q->active()->with([
                    'blocks' => fn($q) => $q->active()
                ]),
                'media',
                'category',
            ])
            ->firstOrFail();

        abort_if(!$product->hasDocs(), 404);

        $purchaseLinks = $product->purchaseLinksFor($locale);

        $sections = $product->docSections->map(fn($s) => [
            'id'    => $s->id,
            'type'  => $s->type,
            'title' => $s->title,
        ]);

        return view('pages.products.docs', compact('product', 'purchaseLinks', 'sections'));
    }

    public function learnIndex(Request $request)
    {
        $query = Product::active()
            ->whereHas('docSections', fn ($query) => $query->active())
            ->with(['media', 'category', 'docSections' => fn ($query) => $query->active()]);

        if ($request->filled('search')) {
            $locale = app()->getLocale();
            $query->where("title->{$locale}", 'like', "%{$request->search}%");
        }

        return view('pages.learn.index', [
            'products' => $query->orderBy('order')->paginate(12)->withQueryString(),
        ]);
    }
}
