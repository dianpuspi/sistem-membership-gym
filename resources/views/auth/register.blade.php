@extends('auth.layouts.app')

@section('content')
<h1 class="h5 mb-1">Daftar Akun Gymora</h1>
<p class="text-muted mb-4">Bikin akun dulu, nggak sampai semenit kok. Mau mulai latihan tinggal login.</p>

<form class="user" action="{{ route('register.process') }}" method="POST">
    @csrf

    <div class="form-group">
        <input type="text" name="name" class="form-control form-control-user @error('name') is-invalid @enderror"
               placeholder="Nama Lengkap" value="{{ old('name') }}">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <input type="email" name="email" class="form-control form-control-user @error('email') is-invalid @enderror"
               placeholder="Email" value="{{ old('email') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <input type="text" name="no_hp" class="form-control form-control-user @error('no_hp') is-invalid @enderror"
               placeholder="No. HP" value="{{ old('no_hp') }}">
        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group row">
        <div class="col-sm-6 mb-3 mb-sm-0">
            <input type="password" name="password" class="form-control form-control-user @error('password') is-invalid @enderror"
                   placeholder="Kata Sandi">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-sm-6">
            <input type="password" name="password_confirmation" class="form-control form-control-user"
                   placeholder="Ulangi Kata Sandi">
        </div>
    </div>
    <button type="submit" class="btn btn-success btn-block">Daftar Sekarang</button>
</form>

<div class="row mt-4">
    <div class="col-12 text-center">
        <p class="text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-muted font-weight-medium ml-1"><b>Masuk</b></a></p>
    </div>
</div>
@endsection