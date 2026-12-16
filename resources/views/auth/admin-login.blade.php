@extends('auth.layouts.app')

@section('content')
                                            <h1 class="h5 mb-1">Selamat Datang Kembali!</h1>
                                            <p class="text-muted mb-4">Masukkan alamat email dan kata sandi Anda untuk mengakses panel admin.</p>
<form class="user" action="{{ route('admin.login.process') }}" method="POST">
    @csrf
    <div class="form-group">
        <input type="email" name="email" class="form-control form-control-user @error('email') is-invalid @enderror"
               placeholder="Alamat Email" value="{{ old('email') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <input type="password" name="password" class="form-control form-control-user" placeholder="Kata Sandi">
    </div>
    <button type="submit" class="btn btn-success btn-block">Masuk</button>
                                                
                                            </form>

                                            <div class="row mt-4">
                                                <div class="col-12 text-center">
                                                    <p class="text-muted mb-2"><a href="{{ route('password.request') }}" class="text-muted font-weight-medium ml-1">Lupa kata sandi Anda?</a></p>
                                                    <p class="text-muted mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-muted font-weight-medium ml-1"><b>Daftar</b></a></p>
                                                </div> <!-- end col -->
                                            </div>
@endsection