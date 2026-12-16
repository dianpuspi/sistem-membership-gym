@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Data Paket</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Data Paket</h4>
                <p class="card-subtitle mb-4">Daftar seluruh paket Gymora.</p>

                <a id="btn-tambah" href="{{ route('admin-paket.create') }}" class="btn btn-primary">
                    <i class="mdi mdi-plus mr-1"></i> Tambah Paket
                </a>

                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap" style="width:100%">
             <thead>
    <tr>
        <th>Nama</th>
        <th>Harga</th>
        <th>Durasi</th>
        <th class="all">Status</th>
        <th class="all">Aksi</th>
        <th class="none">Benefit</th>
    </tr>
</thead>
<tbody>
    @foreach ($pakets as $paket)
        <tr>
            <td>{{ $paket->nama }}</td>
            <td>Rp{{ number_format($paket->harga, 0, ',', '.') }}</td>
            <td>{{ $paket->durasi ?? '-' }}</td>
            
                                <td>
                                    <span class="badge badge-{{ $paket->status === 'Aktif' ? 'success' : 'secondary' }}">{{ ucfirst($paket->status) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin-paket.show', $paket->id) }}" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-eye-outline"></i></a>
                                    <a href="{{ route('admin-paket.edit', $paket->id) }}" class="btn btn-sm btn-outline-secondary"><i class="mdi mdi-pencil-outline"></i></a>
                                    <form action="{{ route('admin-paket.destroy', $paket->id) }}" method="POST" class="d-inline form-hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-trash-can-outline"></i></button>
                                    </form>
                                </td>
                                <td>
                                    <ul class="mb-0 pl-3" style="list-style-type: disc;">
                                        @foreach ($paket->kategori ?? [] as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection