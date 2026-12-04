<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::with('category')->orderBy('category_id')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('manajer.menus', compact('menus', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_available' => ['boolean'],
            'has_spicy_level' => ['boolean'],
            'has_temperature_option' => ['boolean'],
        ], [
            'price.integer' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh minus.',
            'stock.integer' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh minus.',
        ]);

        if ($imageUrl = $this->storeImageUrl($request)) {
            $data['image_url'] = $imageUrl;
        }
        unset($data['image']);

        $data['is_available'] = $request->boolean('is_available', true);
        $data['has_spicy_level'] = $request->boolean('has_spicy_level');
        $data['has_temperature_option'] = $request->boolean('has_temperature_option');

        Menu::create($data);

        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_available' => ['boolean'],
            'has_spicy_level' => ['boolean'],
            'has_temperature_option' => ['boolean'],
        ], [
            'price.integer' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh minus.',
            'stock.integer' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh minus.',
        ]);

        if ($imageUrl = $this->storeImageUrl($request)) {
            $data['image_url'] = $imageUrl;
        }
        unset($data['image']);

        $data['is_available'] = $request->boolean('is_available');
        $data['has_spicy_level'] = $request->boolean('has_spicy_level');
        $data['has_temperature_option'] = $request->boolean('has_temperature_option');

        $menu->update($data);

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $hasActiveOrders = $menu->orderItems()
            ->whereHas('order', fn ($q) => $q->whereNotIn('status', ['completed', 'cancelled']))
            ->exists();

        if ($hasActiveOrders) {
            return back()->with('error', 'Menu tidak dapat dihapus karena masih ada pesanan yang sedang berlangsung.');
        }

        try {
            $imageUrl = $menu->image_url;

            \Illuminate\Support\Facades\DB::transaction(function () use ($menu): void {
                $menu->orderItems()->delete();
                $menu->delete();
            });

            if ($imageUrl && str_starts_with($imageUrl, '/storage/')) {
                Storage::disk('public')->delete(substr($imageUrl, strlen('/storage/')));
            }

            return back()->with('success', 'Menu berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException) {
            return back()->with('error', 'Menu tidak dapat dihapus karena masih terhubung dengan data pesanan.');
        }
    }

    private function storeImageUrl(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');

        // Di production (mis. Vercel serverless), filesystem lokal tidak persisten; simpan sebagai base64 data URI.
        if (app()->environment('production')) {
            $mime = $file->getMimeType() ?: 'image/jpeg';

            return 'data:'.$mime.';base64,'.base64_encode($file->get());
        }

        try {
            $path = $file->store('menus', 'public');

            return '/storage/'.$path;
        } catch (\Throwable) {
            $mime = $file->getMimeType() ?: 'image/jpeg';

            return 'data:'.$mime.';base64,'.base64_encode($file->get());
        }
    }
}
