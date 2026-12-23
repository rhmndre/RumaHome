<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()->store()->firstOrFail()
            ->products()->with('category')->latest()->paginate(12);

        return view('seller.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('seller.products.form', [
            'product' => new Product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['slug'] = Str::slug($validated['name']).'-'.Str::lower(Str::random(6));

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['moderation_status'] = 'pending';

        $request->user()->store()->firstOrFail()->products()->create($validated);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, int $product): View
    {
        $ownedProduct = $request->user()->store()->firstOrFail()->products()->findOrFail($product);

        return view('seller.products.form', [
            'product' => $ownedProduct,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $product): RedirectResponse
    {
        $ownedProduct = $request->user()->store()->firstOrFail()->products()->findOrFail($product);
        $validated = $this->validateProduct($request);
        $previousImage = $ownedProduct->image;
        $detailsChanged = $ownedProduct->category_id !== (int) $validated['category_id']
            || $ownedProduct->name !== $validated['name']
            || $ownedProduct->description !== ($validated['description'] ?? null)
            || (string) $ownedProduct->price !== (string) $validated['price']
            || $request->hasFile('image');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if ($ownedProduct->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']).'-'.Str::lower(Str::random(6));
        }

        if ($detailsChanged) {
            $validated['moderation_status'] = 'pending';
            $validated['moderation_note'] = null;
            $validated['moderated_by'] = null;
            $validated['moderated_at'] = null;
        }

        $ownedProduct->update($validated);

        if ($request->hasFile('image') && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, int $product): RedirectResponse
    {
        $ownedProduct = $request->user()->store()->firstOrFail()->products()->findOrFail($product);

        if ($ownedProduct->image) {
            Storage::disk('public')->delete($ownedProduct->image);
        }

        $ownedProduct->delete();

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:1', 'max:9999999999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
