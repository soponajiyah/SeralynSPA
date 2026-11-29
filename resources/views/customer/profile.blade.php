@extends('customer.layout')

@section('title', 'My Profile | Seralyn')

@section('content')

    <h1 class="section-title">
        <i class="fa-solid fa-user"></i> Profile
        <span class="badge">Account Settings</span>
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
        <div class="card-header">
            <h3><i class="fa-solid fa-user"></i> Profile Information</h3>
        </div>

        <form
            action="{{ route('customer.profile.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group full">
                    <label for="foto_profil">
                        <i class="fa-solid fa-camera"></i> Profile Photo
                    </label>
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
                    <label for="nama">
                        <i class="fa-solid fa-id-card"></i> Full Name
                    </label>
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
                    <label for="email">
                        <i class="fa-solid fa-envelope"></i> Email Address
                    </label>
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
                    <label for="no_telepon">
                        <i class="fa-solid fa-phone"></i> Phone Number
                    </label>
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
                    <label for="alamat">
                        <i class="fa-solid fa-map-marker-alt"></i> Address
                    </label>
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
            </div>
        </form>
    </div>

    <div class="card">
        <button type="button" class="btn btn-ghost" onclick="togglePasswordSection(this)">
            <i class="fa-solid fa-key"></i> Change Password
        </button>

        <div id="password-form" style="display: none; margin-top: 16px;">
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
                        <label for="password">
                            <i class="fa-solid fa-lock"></i> New Password
                        </label>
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
                        <label for="password_confirmation">
                            <i class="fa-solid fa-lock"></i> Confirm New Password
                        </label>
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
                        <i class="fa-solid fa-check"></i> Save Change
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePasswordSection(btn) {
            const form = btn.nextElementSibling;
            if (form.style.display === 'none') {
                form.style.display = 'block';
                btn.classList.add('btn-outline');
                btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i> Hide Password';
            } else {
                form.style.display = 'none';
                btn.classList.remove('btn-outline');
                btn.innerHTML = '<i class="fa-solid fa-key"></i> Change Password';
            }
        }
    </script>

@endsection
