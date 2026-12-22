<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Catalogue;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Services\SubscriptionService;

class ProductController extends Controller
{
    public function index(): View { return view('products.index', ['products' => auth()->user()->catalogues()->with('products.images')->get()->flatMap->products]); }
    public function create(Request $request): View { $catalogues=auth()->user()->catalogues()->with('categories')->get(); $selectedCatalogueId=(int) $request->query('catalogue_id', $catalogues->first()?->id); return view('products.create', ['catalogues'=>$catalogues,'categories'=>$catalogues->first()?->categories ?? collect(),'selectedCatalogueId'=>$selectedCatalogueId]); }
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data=$request->validated(); $catalogue=auth()->user()->catalogues()->findOrFail($data['catalogue_id']);
        if ($data['category_id'] ?? null) abort_unless($catalogue->categories()->whereKey($data['category_id'])->exists(),403);
        if (!(new SubscriptionService)->canCreateProduct(auth()->user(), $catalogue->products()->count())) return back()->withErrors(['name'=>'Your current plan has reached its product limit for this catalogue.']);
        $data['price_minor']=(int) round(((float) $data['price'])*100); unset($data['price'],$data['images']); $data['slug']=$this->uniqueSlug($catalogue,$data['name']);
        $product=$catalogue->products()->create($data); $this->storeImages($product,$request->file('images',[]));
        return redirect()->route('catalogues.edit', $catalogue)->with('status', 'product-created');
    }
    public function edit(Product $product): View { $this->authorizeProduct($product); return view('products.edit', ['product'=>$product,'categories'=>$product->catalogue->categories]); }
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorizeProduct($product); $data=$request->validated(); $data['price_minor']=(int) round(((float) $data['price'])*100); unset($data['price'],$data['images']); $product->update($data); $this->storeImages($product,$request->file('images',[])); return back()->with('status','product-updated');
    }
    public function destroy(Product $product): RedirectResponse { $this->authorizeProduct($product); $product->delete(); return redirect()->route('products.index'); }
    public function destroyImage(Product $product, int $image): RedirectResponse { $this->authorizeProduct($product); $record=$product->images()->findOrFail($image); $record->delete(); if ($record->is_primary) $product->images()->first()?->update(['is_primary'=>true]); return back(); }
    public function setPrimary(Product $product, int $image): RedirectResponse { $this->authorizeProduct($product); $product->images()->update(['is_primary'=>false]); $product->images()->findOrFail($image)->update(['is_primary'=>true]); return back(); }
    private function authorizeProduct(Product $product): void { abort_unless($product->catalogue->user_id === auth()->id(),403); }
    private function uniqueSlug(Catalogue $catalogue,string $name): string { $base=Str::slug($name) ?: 'product'; $slug=$base; $i=2; while($catalogue->products()->where('slug',$slug)->exists()) $slug=$base.'-'.$i++; return $slug; }
    private function storeImages(Product $product,array $files): void
    {
        foreach($files as $file) { if (!$file instanceof UploadedFile) continue; $path=$file->store('uploads/products/'.$product->id,'public'); $product->images()->create(['image_path'=>$path,'file_size'=>$file->getSize(),'mime_type'=>$file->getMimeType(),'display_order'=>$product->images()->count(),'is_primary'=>$product->images()->count()===0]); }
    }
}
