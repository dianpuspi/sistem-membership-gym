@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('data-member.index') }}">Data Member</a></li>
    <li class="breadcrumb-item active">Tambah Member</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Tambah Member</h4>

                <form action="{{ route('data-member.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Kode Member</label>
                        <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode', $kodeOtomatis) }}" readonly>
                        @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="0812-xxxx-xxxx" required>
                        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Paket</label>
                        <select name="paket" id="select-paket" class="form-control @error('paket') is-invalid @enderror">
                            <option value="" data-durasi="">- Belum Pilih Paket -</option>
                            @foreach ($pakets as $p)
                                <option value="{{ $p->nama }}" data-durasi="{{ $p->durasi }}" @selected(old('paket') === $p->nama)>
                                    {{ $p->nama }} ({{ $p->durasi }})
                                </option>
                            @endforeach
                        </select>
                        @error('paket') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
<div class="form-group mb-3">
    <label>Durasi</label>
    <input type="text" name="durasi" id="input-durasi" class="form-control" value="{{ old('durasi') }}" placeholder="Otomatis dari paket" readonly>
</div>


                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="mulai" class="form-control @error('mulai') is-invalid @enderror" value="{{ old('mulai') }}">
                            @error('mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label>Tanggal Berakhir</label>
                            <input type="date" name="berakhir" class="form-control @error('berakhir') is-invalid @enderror" value="{{ old('berakhir') }}">
                            @error('berakhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label>Status</label>
                        <select class="form-control" name="status">
                            <option value="Aktif" @selected(old('status') === 'Aktif')>Aktif</option>
                            <option value="Belum Aktif" @selected(old('status', 'Belum Aktif') === 'Belum Aktif')>Belum Aktif</option>
                            <option value="Expired" @selected(old('status') === 'Expired')>Expired</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('data-member.index') }}" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paketSelect = document.getElementById('select-paket');
        const durasiSelect = document.getElementById('select-durasi');
        const mulaiInput = document.querySelector('input[name="mulai"]');
        const berakhirInput = document.querySelector('input[name="berakhir"]');

        function hitungBerakhir() {
            const mulaiVal = mulaiInput.value;
            const durasiVal = durasiSelect.value;
            const match = durasiVal.match(/(\d+)/);

            if (mulaiVal && match) {
                const bulan = parseInt(match[1], 10);
                const tgl = new Date(mulaiVal);
                tgl.setMonth(tgl.getMonth() + bulan);
                berakhirInput.value = tgl.toISOString().split('T')[0];
            }
        }

        paketSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const durasiPaket = selectedOption.getAttribute('data-durasi');
            if (durasiPaket) {
                durasiSelect.value = durasiPaket;
            }
            hitungBerakhir();
        });

        durasiSelect.addEventListener('change', hitungBerakhir);
        mulaiInput.addEventListener('change', hitungBerakhir);
    });
</script>
@endsection