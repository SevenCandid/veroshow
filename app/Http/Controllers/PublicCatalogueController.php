<?php

namespace App\Http\Controllers;

use App\Models\Catalogue;
use App\Models\Product;
use App\Models\EnquiryClick;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class PublicCatalogueController extends Controller
{
    public function storefront(\App\Models\BusinessProfile $businessProfile): View
    {
        $businessProfile->load(['catalogues' => fn ($query) => $query->where('publication_status', 'published')->orderBy('display_order')]);
        return view('public.storefronts.show', compact('businessProfile'));
    }

    public function show(Catalogue $catalogue): View
    {
        abort_unless($catalogue->publication_status === 'published', 404);
        $catalogue->load(['businessProfile', 'categories', 'products' => fn ($query) => $query->where('visibility_status', 'visible')->where('availability_status', 'available')->with(['images', 'category'])->orderBy('display_order')]);
        return view('public.catalogues.show', compact('catalogue'));
    }

    public function product(Catalogue $catalogue, Product $product): View
    {
        abort_unless($catalogue->publication_status === 'published' && $product->catalogue_id === $catalogue->id && $product->visibility_status === 'visible', 404);
        $product->load(['catalogue.businessProfile', 'images', 'category']);
        return view('public.products.show', compact('catalogue', 'product'));
    }

    public function enquire(Catalogue $catalogue, Product $product): RedirectResponse
    {
        abort_unless($catalogue->publication_status === 'published' && $product->catalogue_id === $catalogue->id && $product->visibility_status === 'visible', 404);
        $number = preg_replace('/\D+/', '', $catalogue->whatsapp_number_override ?: $catalogue->businessProfile->whatsapp_number);
        if (str_starts_with($number, '0')) $number = '233'.substr($number, 1);
        if (str_starts_with($number, '2330')) $number = '233'.substr($number, 4);
        abort_unless($number, 404);
        EnquiryClick::create(['catalogue_id'=>$catalogue->id,'product_id'=>$product->id,'source'=>'whatsapp','ip_hash'=>hash('sha256', request()->ip().'|'.config('app.key'))]);
        $productUrl = route('public.products.show', [$catalogue, $product]);
        $message = "Hello, I am interested in {$product->name} from {$catalogue->name}.\n\nProduct link: {$productUrl}";
        return redirect()->away('https://wa.me/'.$number.'?'.http_build_query(['text' => $message]));
    }
}
