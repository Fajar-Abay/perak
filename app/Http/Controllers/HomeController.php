<?php

namespace App\Http\Controllers;

use App\Models\Harga;
use App\Models\Riwayat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();

        $chartData = [];
        $dailyUpdates = [];

        foreach ($kategoris as $kategori) {
            $hargas = Harga::where('kategori_id', $kategori->id)->get();

            $hargaUntukChart = $hargas->first();

            if ($hargaUntukChart) {
                $riwayatBulanan = DB::table('riwayats')
                    ->select(
                        'bulan',
                        'tahun',
                        DB::raw('MAX(harga_beli) as harga_beli'),
                        DB::raw('MAX(harga_jual) as harga_jual')
                    )
                    ->where('harga_id', $hargaUntukChart->id)
                    ->groupBy('bulan', 'tahun')
                    ->orderBy('tahun', 'asc')
                    ->orderBy('bulan', 'asc')
                    ->get();

                if ($riwayatBulanan->count() > 0) {
                    $labels = $riwayatBulanan->map(function($item) {
                        try {
                            $date = Carbon::createFromDate($item->tahun, $item->bulan, 1);
                            return $date->translatedFormat('M Y');
                        } catch (\Exception $e) {
                            return '';
                        }
                    })->filter();

                    $chartData[$kategori->id] = [
                        'labels' => $labels->values()->toArray(),
                        'harga_beli' => $riwayatBulanan->pluck('harga_beli')->map(fn($harga) => floatval($harga))->values()->toArray(),
                        'harga_jual' => $riwayatBulanan->pluck('harga_jual')->map(fn($harga) => floatval($harga))->values()->toArray(),
                        'kategori' => $kategori->nama_kategori,
                        'gram' => $hargaUntukChart->gram
                    ];
                }
            }

            $dailyUpdates[$kategori->id] = [
                'nama_kategori' => $kategori->nama_kategori,
                'hargas' => []
            ];

            foreach ($hargas as $harga) {
                $latestRiwayat = DB::table('riwayats')
                    ->where('harga_id', $harga->id)
                    ->orderBy('tanggal', 'desc')
                    ->first();

                if ($latestRiwayat) {
                    $dailyUpdates[$kategori->id]['hargas'][] = [
                        'gram' => $harga->gram,
                        'harga_beli' => floatval($latestRiwayat->harga_beli),
                        'harga_jual' => floatval($latestRiwayat->harga_jual),
                        'tanggal_update' => Carbon::parse($latestRiwayat->tanggal)->format('d M Y')
                    ];
                } else {
                    $dailyUpdates[$kategori->id]['hargas'][] = [
                        'gram' => $harga->gram,
                        'harga_beli' => floatval($harga->harga_beli),
                        'harga_jual' => floatval($harga->harga_jual),
                        'tanggal_update' => 'Data Dasar'
                    ];
                }
            }
        }

        $productsByCategory = [];
        foreach ($kategoris as $kategori) {
            $productsByCategory[$kategori->id] = \App\Models\Product::where('kategori_id', $kategori->id)
                ->where('stok', '>', 0)
                ->take(5)
                ->get();
        }

        return view('home', compact('kategoris', 'chartData', 'dailyUpdates', 'productsByCategory'));
    }
}
