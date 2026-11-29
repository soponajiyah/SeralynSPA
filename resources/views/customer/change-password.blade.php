@extends('customer.layout')

@section('title', 'Change Password | Seralyn')

@section('content')

    <h1 class="section-title">
        <i class="fa-solid fa-key"></i> Change Password
    </h1>

    @if (session('success'))
        <div class="message success" style="margin-bottom:20px;">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="message error" style="margin-bottom:20px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">

        <p style="color:#82786d;font-size:13px;margin-bottom:16px;">
            Halaman ini menampilkan hash password Anda dalam bentuk titik-titik (tidak dapat dilihat)
            untuk keamanan. Gunakan tombol <strong>Change Password</strong> di bawah untuk mengganti kata sandi.
        </p>

        <div class="password-masked">
            <span class="mask-label">Password hash (masked):</span>
            <span>{{ str_repeat('•', strlen(Auth::user()->password)) }}</span>
        </div>

        <h2 style="font-size:16px;color:#40362f;margin:24px 0 10px;">
            <i class="fa-solid fa-pencil"></i> Ubah Password
        </h2>

        <p style="color:#82786d;font-size:13px;margin-bottom:16px;">
            Isi form berikut untuk mengganti password Anda. Biarkan kosong jika tidak ingin mengubah.
        </p>

        <form
            action="{{ route('customer.password.update') }}"
            method="POST"
        >
            @csrf

            <div class="password-row">
                <div class="field">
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

                <div class="field">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                    >
                </div>

                <button type="button" class="toggle" onclick="togglePassword()">
                    <i class="fa-solid fa-eye"></i> Tampil
                </button>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn">
                    <i class="fa-solid fa-check"></i> Change Password
                </button>
                <a href="{{ route('customer.profile') }}" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>

    </div>

@endsection

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const button = event && event.target;

        if (input.type === 'password') {
            input.type = 'text';
            confirmInput.type = 'text';
            button.innerHTML = '<i class="fa-solid fa-eye-slash"></i> Sembunyikan';
        } else {
            input.type = 'password';
            confirmInput.type = 'password';
            button.innerHTML = '<i class="fa-solid fa-eye"></i> Tampil';
        }
    }
</script>
@endpush
