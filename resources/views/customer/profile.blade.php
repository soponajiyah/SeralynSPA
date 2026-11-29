@extends('customer.layout')

@section('title', 'My Profile | Seralyn')

@section('content')

    <h1 class="section-title">
        <i class="fa-solid fa-user"></i> My Profile
    </h1>

    @if (session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="message error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">

        <form
            action="{{ route('customer.profile.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group full">
                    <label for="foto_profil">Profile Photo</label>
                    <input
                        type="file"
                        id="foto_profil"
                        name="foto_profil"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    @error('foto_profil')
                        <p class="text-danger" style="font-size:12px;margin-top:7px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama">Full Name</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', Auth::user()->nama) }}"
                        required
                    >
                    @error('nama')
                        <p class="text-danger" style="font-size:12px;margin-top:7px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', Auth::user()->email) }}"
                        required
                    >
                    @error('email')
                        <p class="text-danger" style="font-size:12px;margin-top:7px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_telepon">Phone Number</label>
                    <input
                        type="text"
                        id="no_telepon"
                        name="no_telepon"
                        value="{{ old('no_telepon', Auth::user()->no_telepon) }}"
                    >
                    @error('no_telepon')
                        <p class="text-danger" style="font-size:12px;margin-top:7px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="alamat">Address</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                    >{{ old('alamat', Auth::user()->alamat) }}</textarea>
                    @error('alamat')
                        <p class="text-danger" style="font-size:12px;margin-top:7px;">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="btn-group">
                <button type="submit" class="btn">
                    <i class="fa-solid fa-save"></i> Save Changes
                </button>
                <a href="{{ route('home') }}" class="btn btn-outline">
                    <i class="fa-solid fa-home"></i> Home
                </a>
            </div>
        </form>
    </div>

    <div class="card">
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:#40362f;margin-bottom:10px;">
            <i class="fa-solid fa-key"></i> Change Password
        </h3>

        <p style="color:#82786d;font-size:13px;margin-bottom:16px;">
            Isi form berikut untuk mengganti password Anda. Biarkan kosong jika tidak ingin mengubah.
        </p>

        <form
            action="{{ route('customer.password.update') }}"
            method="POST"
        >
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                    >
                    @error('password')
                        <p class="text-danger" style="font-size:12px;margin-top:7px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                    >
                    @error('password_confirmation')
                        <p class="text-danger" style="font-size:12px;margin-top:7px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="btn-group" style="margin-top:18px;">
                <button type="submit" class="btn">
                    <i class="fa-solid fa-check"></i> Change Password
                </button>
            </div>
        </form>
    </div>

@endsection
