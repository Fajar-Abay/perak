<?php

namespace App\Http\Controllers\Admin;

use App\Models\Harga;
use App\Models\Riwayat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class HargaController extends Controller
{
    /**
     * Menampilkan daftar harga
     */
    public function index()
    {
        try {
            $hargas = Harga::with('kategori')->get();
            $kategoris = Kategori::all();
            return view('admin.harga.index', compact('hargas', 'kategoris'));
        } catch (\Exception $e) {
            Log::error('Gagal memuat halaman harga: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data harga.');
        }
    }

    /**
     * Menyimpan harga baru
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'kategori_id' => 'required|exists:kategoris,id',
                'gram' => 'required|string',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
            ]);

            // Gunakan transaction untuk memastikan konsistensi data
            DB::transaction(function () use ($request) {
                $harga = Harga::create($request->all());

                // Catat riwayat pertama kali harga dibuat
                Riwayat::create([
                    'harga_id' => $harga->id,
                    'harga_beli' => $request->harga_beli,
                    'harga_jual' => $request->harga_jual,
                    'tanggal' => now()->toDateString(),
                    'bulan' => now()->month,
                    'tahun' => now()->year,
                ]);
            });

            return redirect()->route('admin.harga.index')->with('success', 'Harga berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan harga: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menambahkan harga.');
        }
    }

    /**
     * Mengupdate harga dan menyimpan riwayat
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'kategori_id' => 'required|exists:kategoris,id',
                'gram' => 'required|string',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
            ]);

            // Gunakan transaction
            DB::transaction(function () use ($request, $id) {
                $harga = Harga::findOrFail($id);

                // Cek apakah ada perubahan pada harga_beli atau harga_jual
                $hargaBerubah = (float)$harga->harga_beli != (float)$request->harga_beli ||
                               (float)$harga->harga_jual != (float)$request->harga_jual;

                // Simpan riwayat hanya jika ada perubahan harga
                if ($hargaBerubah) {
                    Riwayat::create([
                        'harga_id' => $harga->id,
                        'harga_beli' => $harga->harga_beli, // Harga lama
                        'harga_jual' => $harga->harga_jual, // Harga lama
                        'tanggal' => now()->toDateString(),
                        'bulan' => now()->month,
                        'tahun' => now()->year,
                    ]);
                }

                // Update harga dengan data baru
                $harga->update($request->all());
            });

            return redirect()->route('admin.harga.index')->with('success', 'Harga berhasil diupdate');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui harga: ' . $e->getMessage(), [
                'id' => $id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui harga.');
        }
    }

    /**
     * Menghapus harga
     */
    public function destroy($id)
    {
        try {
            $harga = Harga::findOrFail($id);
            $harga->delete();

            return redirect()->route('admin.harga.index')->with('success', 'Harga berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus harga: ' . $e->getMessage(), [
                'id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus harga.');
        }
    }

    /**
     * Menampilkan riwayat harga
     */
    public function riwayat($id)
    {
        try {
            $harga = Harga::with('riwayats')->findOrFail($id);
            $riwayats = $harga->riwayats()->orderBy('created_at', 'desc')->paginate(10);

            // Debug: Log data riwayat
            Log::info('Data riwayat untuk harga ID: ' . $id, [
                'jumlah_riwayat' => $riwayats->count(),
                'riwayats' => $riwayats->toArray()
            ]);

            return view('admin.harga.riwayat', compact('harga', 'riwayats'));
        } catch (\Exception $e) {
            Log::error('Gagal memuat riwayat harga: ' . $e->getMessage(), [
                'harga_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('admin.harga.index')->with('error', 'Gagal memuat riwayat harga.');
        }
    }
}
