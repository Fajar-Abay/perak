<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\Profile;
use App\Models\Riwayat;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        // Total Statistics
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalRevenue = OrderItem::sum('harga');

        // Order Status Count
        $pendingOrders = Order::where('status', 'pending')->count();
        $prosesOrders = Order::where('status', 'proses')->count();
        $selesaiOrders = Order::where('status', 'selesai')->count();

        // Recent Orders
        $recentOrders = Order::withCount('orderItems')
            ->latest()
            ->take(5)
            ->get();

        // Top Selling Products
        $topProducts = OrderItem::select('product_id',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(harga) as total_revenue')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_orders')
            ->take(5)
            ->get();

        // Monthly Revenue (last 6 months)
        $monthlyRevenue = OrderItem::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(harga) as revenue')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Price History (latest)
        $priceHistory = Riwayat::with('harga')
            ->latest()
            ->take(5)
            ->get();

        // Low Stock Products
        $lowStockProducts = Product::where('stok', '<', 10)
            ->orderBy('stok')
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalOrders',
            'totalProducts',
            'totalRevenue',
            'pendingOrders',
            'prosesOrders',
            'selesaiOrders',
            'recentOrders',
            'topProducts',
            'monthlyRevenue',
            'priceHistory',
            'lowStockProducts'
        ));
    }

    public function profile()
    {
        // Ambil data profile pertama atau buat yang baru jika belum ada
        $profile = Profile::first();

        if (!$profile) {
            $profile = Profile::create([
                'nama' => '',
                'tentang_kami' => '',
                'logo' => '',
                'alamat' => '',
                'email' => '',
                'no_hp' => ''
            ]);
        }

        return view('admin.profile', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tentang_kami' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'alamat' => 'required|string',
            'email' => 'required|email',
            'no_hp' => 'required|string|max:20'
        ]);

        $profile = Profile::findOrFail($id);
        $data = $request->except('logo');

        // Handle upload logo
        if ($request->hasFile('logo')) {
            try {
                // Validasi file
                if (!$request->file('logo')->isValid()) {
                    return redirect()->back()->with('error', 'File logo tidak valid.');
                }

                $logoFile = $request->file('logo');

                // Hapus logo lama jika ada
                if ($profile->logo && Storage::disk('public')->exists('logo/' . $profile->logo)) {
                    Storage::disk('public')->delete('logo/' . $profile->logo);
                }

                // Generate unique name
                $logoName = time() . '_' . uniqid() . '.' . $logoFile->getClientOriginalExtension();

                // Simpan file ke storage public
                $path = $logoFile->storeAs('logo', $logoName, 'public');

                if (!$path) {
                    return redirect()->back()->with('error', 'Gagal menyimpan logo.');
                }

                $data['logo'] = $logoName;

            } catch (\Exception $e) {
                \Log::error('Logo upload error: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Terjadi kesalahan saat mengupload logo: ' . $e->getMessage());
            }
        }

        $profile->update($data);

        return redirect()->route('admin.profile')->with('success', 'Profile berhasil diupdate!');
    }


}
