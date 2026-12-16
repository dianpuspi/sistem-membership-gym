@extends('user.layouts.app')

@section('content')
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Profil</li>
                    </ol>

@php
    $statusMember = $member->status_tampil ?? 'Belum Aktif';
    $badge = match($statusMember) {
        'Aktif' => 'badge-soft-success',
        'Expired' => 'badge-soft-danger',
        default => 'badge-secondary',
    };
@endphp

<ol class="breadcrumb">
    <li class="breadcrumb-item active">Profil</li>
</ol>

<h4 class="mb-1">Profil Saya</h4>
<p class="text-muted mb-4">Kelola informasi profil dan data keanggotaan Anda.</p>

{{-- Informasi Membership --}}
<div class="card">
    <div class="card-body">
        <div class="row align-items-center mb-4">
            <div class="col">
                <div class="media align-items-center">
                    <div class="avatar-xs mr-3">
                        <span class="avatar-title bg-success rounded-circle">
                            <i class="mdi mdi-medal-outline"></i>
                        </span>
                    </div>
                    <div class="media-body">
                        <h5 class="mb-0">Informasi Membership</h5>
                    </div>
                </div>
            </div>
            <div class="col-auto">
                <span class="badge {{ $badge }}">{{ $statusMember }}</span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <h6 class="text-uppercase font-size-12 text-muted mb-3">Kode Member</h6>
                <span class="h4 mb-0">{{ $member->kode ?? '-' }}</span>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <h6 class="text-uppercase font-size-12 text-muted mb-3">Paket Membership</h6>
                <span class="h4 mb-0">{{ $member->paket ?? '-' }}</span>
            </div>
            <div class="col-md-4">
                <h6 class="text-uppercase font-size-12 text-muted mb-3">Berlaku Hingga</h6>
                <span class="h4 mb-0">
                    {{ !empty($member?->berakhir) ? \Carbon\Carbon::parse($member->berakhir)->translatedFormat('d F Y') : '-' }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Informasi Pribadi --}}
<div class="card">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <div class="media align-items-center">
                    <div class="avatar-xs mr-3">
                        <span class="avatar-title bg-primary rounded-circle">
                            <i class="mdi mdi-account-outline"></i>
                        </span>
                    </div>
                    <div class="media-body">
                        <h5 class="mb-0">Informasi Pribadi</h5>
                    </div>
                </div>
            </div>
            <div class="col-auto">
                <a href="{{ route('user.profil.edit') }}" class="btn btn-outline-secondary">
                    <i class="mdi mdi-pencil-outline mr-1"></i> Edit Profil
                </a>
            </div>
        </div>

        <ul class="list-group list-group-flush">
            <li class="list-group-item px-0">
                <div class="row">
                    <div class="col-4 col-md-3 text-muted">Nama Lengkap</div>
                    <div class="col-8 col-md-9">: {{ $user->name }}</div>
                </div>
            </li>
            <li class="list-group-item px-0">
                <div class="row">
                    <div class="col-4 col-md-3 text-muted">Email</div>
                    <div class="col-8 col-md-9">: {{ $user->email }}</div>
                </div>
            </li>
            <li class="list-group-item px-0">
                <div class="row">
                    <div class="col-4 col-md-3 text-muted">Nomor HP</div>
                    <div class="col-8 col-md-9">: {{ $user->no_hp ?? '-' }}</div>
                </div>
            </li>
        </ul>
    </div>
</div>

{{-- Keamanan Akun --}}
<div class="card">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <div class="media align-items-center">
                    <div class="avatar-xs mr-3">
                        <span class="avatar-title bg-secondary rounded-circle">
                            <i class="mdi mdi-lock-outline"></i>
                        </span>
                    </div>
                    <div class="media-body">
                        <h5 class="mb-1">Keamanan Akun</h5>
                        <p class="text-muted mb-0">Pastikan password akun Anda tetap aman dan mudah diingat.</p>
                    </div>
                </div>
            </div>
            <div class="col-auto">
                <a href="{{ route('user.profil.ganti-password') }}" class="btn btn-outline-secondary">
                    <i class="mdi mdi-lock-outline mr-1"></i> Ganti Password
                </a>
            </div>
        </div>
    </div>
</div>
@endsection