@extends('user.layouts.app')

@section('content')
@php
    $user = auth()->user();

    // Cek apakah member pernah melakukan transaksi pembayaran yang berhasil (Lunas)
    $pernahTransaksiLunas = \App\Models\User\Transaksi::where('user_id', $user->id)
        ->where('status', 'Lunas')
        ->exists();

    $kodeMember = 'GYM-' . str_pad($user->id, 5, '0', STR_PAD_LEFT);
@endphp

<style>
    .kartu-member {
        position: relative;
        width: 100%;
        max-width: 500px;
        aspect-ratio: 1.586 / 1; /* Proporsi standar kartu ATM/Member */
        border-radius: 22px;
        overflow: hidden;
        color: #ffffff;
        /* Geser posisi ke 54% & zoom 112% agar garis putih di bawah terpotong sempurna */
        background: #0d110e url("{{ asset('admin/images/kartu-member-bg.png') }}") center 54% / 109% 112% no-repeat;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        font-family: inherit;
    }

    /* Posisi kode member tepat di atas garis hijau sebelah "KODE MEMBER" */
    .kartu-kode-value {
        position: absolute;
        top: 58.2%;
        left: 36.2%;
        font-size: clamp(14px, 3.3vw, 18px);
        font-weight: 800;
        color: #84cc16;
        letter-spacing: 1.6px;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.95);
    }

    /* Nama Member di bagian bawah kiri kartu */
    .kartu-nama-area {
        position: absolute;
        bottom: 10.5%;
        left: 7.5%;
        max-width: 58%;
        text-align: left;
    }

    .kartu-label {
        font-size: 9.5px;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 3px;
    }

    .kartu-nilai {
        font-size: clamp(15px, 3.5vw, 19px);
        font-weight: 700;
        color: #ffffff;
        letter-spacing: 0.5px;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.9);
    }

    /* Mode Cetak: hanya tampilkan kartu dengan ukuran presisi */
    @media print {
        body * {
            visibility: hidden;
        }
        #area-cetak-kartu,
        #area-cetak-kartu * {
            visibility: visible;
        }
        #area-cetak-kartu {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }
        .kartu-member {
            width: 85.6mm !important;
            height: 53.98mm !important;
            max-width: none !important;
            box-shadow: none !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<ol class="breadcrumb d-print-none">
    <li class="breadcrumb-item active">Kartu Member</li>
</ol>

<div class="row justify-content-center">
    <div class="col-xl-6 col-lg-8 text-center">

        @if ($pernahTransaksiLunas)
            <div id="area-cetak-kartu">
                <div class="kartu-member mx-auto text-left">
                    {{-- Kode Member permanen --}}
                    <div class="kartu-kode-value">{{ $kodeMember }}</div>

                    {{-- Nama Member --}}
                    <div class="kartu-nama-area">
                        <div class="kartu-label">Nama Member</div>
                        <div class="kartu-nilai text-truncate">{{ $user->name }}</div>
                    </div>
                </div>
            </div>

            <div class="d-print-none mt-4">
                <button type="button" onclick="window.print()" class="btn btn-success px-4">
                    <i class="mdi mdi-printer mr-1"></i> Cetak Kartu
                </button>
            </div>
        @else
            <div class="card shadow-sm border-0">
                <div class="card-body py-5">
                    <i class="mdi mdi-card-account-details-outline text-muted" style="font-size: 48px;"></i>
                    <h5 class="mt-3 mb-2">Kartu Member Belum Tersedia</h5>
                    <p class="text-muted mb-4">
                        Selesaikan pembayaran paket membership terlebih dahulu untuk mendapatkan kartu member permanen kamu.
                    </p>
                    <a href="{{ url('/user/membership') }}" class="btn btn-primary">
                        Pilih Paket Membership
                    </a>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection