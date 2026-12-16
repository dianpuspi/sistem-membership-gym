@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('data-member.index') }}">Data Member</a></li>
    <li class="breadcrumb-item active">Detail Member</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Detail Member</h4>

                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">Kode Member</th>
                        <td>{{ $member->kode }}</td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $member->nama }}</td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td>{{ $member->no_hp }}</td>
                    </tr>
                    <tr>
                        <th>Paket</th>
                        <td>{{ $member->paket ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>{{ $member->durasi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai</th>
                        <td>{{ $member->mulai ? \Carbon\Carbon::parse($member->mulai)->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Berakhir</th>
                        <td>{{ $member->berakhir ? \Carbon\Carbon::parse($member->berakhir)->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>{{ $member->status_tampil }}</td>
                    </tr>
                </table>

                <a href="{{ route('data-member.edit', $member->id) }}" class="btn btn-primary">Edit</a>
<a href="{{ route('data-member.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection