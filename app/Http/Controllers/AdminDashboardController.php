<?php

namespace App\Http\Controllers;

use App\Models\Admin\Member;
use App\Models\Admin\Paket;
use App\Models\User\Transaksi;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalMember   = Member::count();
        $memberAktif   = Member::where('status', 'Aktif')->count();
        $memberExpired = Member::where('status', 'Expired')->count();

        // Donut: distribusi member per paket
        $labelPaket  = [];
        $jumlahPaket = [];
        foreach (Paket::all() as $p) {
            $labelPaket[]  = $p->nama;
            $jumlahPaket[] = Member::where('paket', $p->nama)->count();
        }

        // Bar + sparkline: member baru & pendapatan per bulan (tahun berjalan)
        $bulanLabels      = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $memberPerBulan   = [];
        $pendapatanPerBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $memberPerBulan[] = Member::whereYear('created_at', now()->year)
                                      ->whereMonth('created_at', $m)
                                      ->count();

            $pendapatanPerBulan[] = (int) Transaksi::where('status', 'Lunas')
                                      ->whereYear('tanggal_bayar', now()->year)
                                      ->whereMonth('tanggal_bayar', $m)
                                      ->sum('jumlah');
        }

        // Card 4: pendapatan bulan ini + persentase vs bulan lalu
        $pendapatanBulanIni  = $pendapatanPerBulan[now()->month - 1];
        $bulanLalu           = now()->subMonthNoOverflow();
        $pendapatanBulanLalu = (int) Transaksi::where('status', 'Lunas')
                                    ->whereYear('tanggal_bayar', $bulanLalu->year)
                                    ->whereMonth('tanggal_bayar', $bulanLalu->month)
                                    ->sum('jumlah');
        $persenPendapatan = $pendapatanBulanLalu > 0
            ? round((($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100, 1)
            : null;

        // Card 1: member baru bulan ini
        $memberBaruBulanIni = $memberPerBulan[now()->month - 1];

        // Tabel kiri: member segera expired
        $memberSegeraExpired = Member::where('status', 'Aktif')
            ->whereNotNull('berakhir')
            ->orderBy('berakhir', 'asc')
            ->take(5)
            ->get();

        // Tabel kanan: 5 transaksi lunas terakhir
        $transaksiTerkini = Transaksi::with(['user', 'paket'])
            ->where('status', 'Lunas')
            ->orderByDesc('tanggal_bayar')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMember',
            'memberAktif',
            'memberExpired',
            'labelPaket',
            'jumlahPaket',
            'bulanLabels',
            'memberPerBulan',
            'pendapatanPerBulan',
            'pendapatanBulanIni',
            'persenPendapatan',
            'memberBaruBulanIni',
            'memberSegeraExpired',
            'transaksiTerkini'
        ));
    }
}