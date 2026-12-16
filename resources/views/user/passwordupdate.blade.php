@extends('user.layouts.app')

@section('content')
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user.profil') }}">Profil</a></li>
                        <li class="breadcrumb-item active">Ganti Password</li>
                    </ol>

<div class="row justify-content-center">
    <div class="col-xl-7 col-lg-9">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Ganti Password</h4>
                <p class="card-subtitle mb-4">Gunakan password yang sulit ditebak.</p>

                <form class="form-horizontal" action="{{ route('user.profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group row mb-3">
                        <label for="password_lama" class="col-3 col-form-label">Password Lama</label>
                        <div class="col-9">
                            <input type="password" id="password_lama" name="password_lama"
                                   class="form-control @error('password_lama') is-invalid @enderror">
                            @error('password_lama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="password" class="col-3 col-form-label">Password Baru</label>
                        <div class="col-9">
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror">
                            <small class="form-text text-muted">Minimal 6 karakter.</small>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="password_confirmation" class="col-3 col-form-label">Ulangi Password</label>
                        <div class="col-9">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-0 justify-content-end row">
                        <div class="col-9">
                            <button type="submit" class="btn btn-primary">Ubah Password</button>
                            <a href="{{ route('user.profil') }}" class="btn btn-light">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection