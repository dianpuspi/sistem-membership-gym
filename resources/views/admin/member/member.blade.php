@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Data Member</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Data Member</h4>
                <p class="card-subtitle mb-4">
                    Daftar seluruh member Gymora beserta paket aktif dan masa berlakunya. Gunakan kolom pencarian untuk menemukan member berdasarkan nama atau kode member, contoh: <code>GYM-0001</code>.
                </p>

                <a id="btn-tambah" href="{{ route('data-member.create') }}" class="btn btn-primary mb-3">
                    <i class="mdi mdi-plus mr-1"></i> Tambah Member
                </a>

                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th>Paket</th>
                            <th>Durasi</th>
                            <th>Mulai</th>
                            <th>Berakhir</th>
                            <th class="all">Status</th>
                            <th class="all">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($members as $member)
                            <tr>
                                <td>{{ $member->kode }}</td>
                                <td>{{ $member->nama }}</td>
                                <td>{{ $member->no_hp }}</td>
                                <td>{{ $member->paket ?? '-' }}</td>
                                <td>{{ $member->durasi ?? '-' }}</td>
                                <td>{{ $member->mulai ? \Carbon\Carbon::parse($member->mulai)->format('Y/m/d') : '-' }}</td>
                                <td>{{ $member->berakhir ? \Carbon\Carbon::parse($member->berakhir)->format('Y/m/d') : '-' }}</td>
                                <td>
                                    @php
                                        $badge = match($member->status_tampil) {
                                            'Aktif' => 'success',
                                            'Expired' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge badge-{{ $badge }}">{{ $member->status_tampil }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('data-member.show', $member->id) }}" class="btn btn-sm btn-outline-primary" title="Detail"><i class="mdi mdi-eye-outline"></i></a>
                                    <a href="{{ route('data-member.edit', $member->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="mdi mdi-pencil-outline"></i></a>
                                    <form action="{{ route('data-member.destroy', $member->id) }}" method="POST" class="d-inline form-hapus">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="mdi mdi-trash-can-outline"></i></button>
</form>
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