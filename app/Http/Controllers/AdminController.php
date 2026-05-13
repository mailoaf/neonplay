<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminController extends Controller
{
    // ... index, products, etc.
    public function index()
    {
        // 1. Total Revenue (Active + Completed)
        $totalRevenue = Rental::whereIn('status', ['confirmed', 'returning', 'completed'])->sum('total_price');

        // 2. Active Rentals (Confirmed/Paid only)
        $activeRentals = Rental::whereIn('status', ['confirmed', 'returning'])->count();

        // 3. Total Users
        $totalUsers = User::count();

        // 4. Consoles Out (Dummy Logic)
        $consolesOut = min(100, $activeRentals * 15);

        // 5. Data Chart (Revenue from Confirmed & Completed)
        $revenueData = Rental::whereIn('status', ['confirmed', 'returning', 'completed'])
            ->where('created_at', '>=', Carbon::now()->subDays(6))
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_price) as total')
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $chartLabels = [];
        $chartValues = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $label = Carbon::now()->subDays($i)->format('D');
            $chartLabels[] = $label;
            $found = $revenueData->firstWhere('date', $date);
            $chartValues[] = $found ? $found->total : 0;
        }

        return view('admin.dashboard', compact(
            'totalRevenue', 
            'activeRentals', 
            'totalUsers', 
            'consolesOut',
            'chartLabels',
            'chartValues'
        ));
    }

    public function products()
    {
        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    public function orders(Request $request)
    {
        $orders = $this->getFilteredOrders($request);

        $activeIncome = $orders->whereIn('status', ['confirmed', 'returning'])->sum('total_price');
        $completedIncome = $orders->where('status', 'completed')->sum('total_price');
        $totalIncome = $activeIncome + $completedIncome;

        return view('admin.orders', compact('orders', 'activeIncome', 'completedIncome', 'totalIncome'));
    }

    public function printOrders(Request $request)
    {
        $orders = $this->getFilteredOrders($request);

        $activeIncome = $orders->whereIn('status', ['confirmed', 'returning'])->sum('total_price');
        $completedIncome = $orders->where('status', 'completed')->sum('total_price');
        $totalIncome = $activeIncome + $completedIncome;

        return view('admin.orders-print', compact('orders', 'activeIncome', 'completedIncome', 'totalIncome'));
    }

    private function getFilteredOrders(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        return Rental::with(['user', 'product'])
            ->when($search, function ($query, $search) {
                // Remove ORD- prefix if present for ID search
                $cleanSearch = str_replace('ORD-', '', $search);
                $cleanSearch = ltrim($cleanSearch, '0');

                return $query->where(function ($q) use ($search, $cleanSearch) {
                    $q->where('id', 'like', "%{$cleanSearch}%")
                      ->orWhereHas('user', function ($qu) use ($search) {
                          $qu->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('product', function ($qp) use ($search) {
                          $qp->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->when($status && $status !== 'all', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'DESC')
            ->get();
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price_per_day' => 'required|numeric',
            'stock' => 'required|integer',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        Product::create($data);

        return redirect()->back()->with('success', 'Product created successfully');
    }

    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price_per_day' => 'required|numeric',
            'stock' => 'required|integer',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->back()->with('success', 'Product updated successfully');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->back()->with('success', 'Product deleted successfully');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,returning,completed,cancelled',
        ]);

        $rental = Rental::findOrFail($id);
        $rental->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Order status updated successfully');
    }

    public function settings()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except('_token');
        
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}
