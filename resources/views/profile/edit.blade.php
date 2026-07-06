@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle"></i> Profile Saya
                </h5>
            </div>

            <div class="card-body">

                @if(session('status'))
                    <div class="alert alert-success">
                        Profil berhasil diperbarui.
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', auth()->user()->name) }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', auth()->user()->email) }}"
                            required>
                    </div>

                    <button class="btn btn-primary">
                        <i class="bi bi-check-square"></i>
                        Simpan
                    </button>

                </form>

                <hr>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password baru">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Konfirmasi password">
                    </div>

                    <button class="btn btn-warning">
                        <i class="bi bi-key"></i>
                        Ubah Password
                    </button>

                </form>

                <hr>

                <form method="POST"
                      action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Yakin ingin menghapus akun?')">
                    @csrf
                    @method('DELETE')

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password">
                    </div>

                    <button class="btn btn-danger">
                        <i class="bi bi-trash"></i>
                        Hapus Akun
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection