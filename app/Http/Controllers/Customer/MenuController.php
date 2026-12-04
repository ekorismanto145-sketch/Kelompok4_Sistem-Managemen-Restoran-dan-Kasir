<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $menus = Menu::with('category')
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $occupiedTables = Order::where('type', 'dine_in')
            ->whereNotNull('table_number')
            ->whereNotIn('status', [OrderStatus::Selesai->value, OrderStatus::Batal->value])
            ->pluck('table_number')
            ->map(fn ($n) => (int) $n)
            ->unique()
            ->values()
            ->all();

        return view('customer.menu', compact('categories', 'menus', 'occupiedTables'));
    }
}
