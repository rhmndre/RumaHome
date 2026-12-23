<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    // READ : menampilkan semua produk
    public function index()
    {
        $products = Product::with(['category', 'store'])
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    // CREATE : menampilkan form untuk membuat produk baru
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    // CREATE : menyimpan produk baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'required|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name'])
        .'-'.Str::lower(Str::random(6));

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    // READ : menampilkan detail produk tertentu
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    // UPDATE : menampilkan form untuk mengedit produk tertentu
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    // UPDATE : menyimpan perubahan produk ke database
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,'.$product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    // DELETE : menghapus produk tertentu dari database
    public function destroy(Product $product)
    {

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function moderate(Request $request, Product $product, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'moderation_status' => ['required', 'in:approved,rejected'],
            'moderation_note' => ['required_if:moderation_status,rejected', 'nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $product, $validated, $auditLogger): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);

            if ($lockedProduct->moderation_status !== 'pending') {
                throw ValidationException::withMessages([
                    'moderation_status' => 'Produk ini sudah dimoderasi.',
                ]);
            }

            $lockedProduct->update([
                'moderation_status' => $validated['moderation_status'],
                'moderation_note' => $validated['moderation_note'] ?? null,
                'moderated_by' => $request->user()->id,
                'moderated_at' => now(),
            ]);
            $auditLogger->record($request, 'product.moderated', $lockedProduct, [
                'moderation_status' => $lockedProduct->moderation_status,
            ]);
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Status moderasi produk diperbarui.');
    }

    public function toggleFeatured(Request $request, Product $product, AuditLogger $auditLogger): RedirectResponse
    {
        DB::transaction(function () use ($request, $product, $auditLogger): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);

            if ($lockedProduct->moderation_status !== 'approved') {
                throw ValidationException::withMessages([
                    'is_featured' => 'Hanya produk yang disetujui yang dapat dijadikan produk unggulan.',
                ]);
            }

            $lockedProduct->update(['is_featured' => ! $lockedProduct->is_featured]);
            $auditLogger->record($request, 'product.featured_updated', $lockedProduct, [
                'is_featured' => $lockedProduct->is_featured,
            ]);
        });

        return redirect()->route('admin.products.index')->with('success', 'Status produk unggulan diperbarui.');
    }
}
