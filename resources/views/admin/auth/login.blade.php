<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/brand/alenkosa-mark.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/alenkosa-mark.png') }}">
    <title>Masuk | Alenkosa</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-page px-4">
    <div class="w-full max-w-md rounded-2xl border border-ink/10 bg-white p-8 shadow-[0_18px_50px_rgba(0,10,165,0.08)]">
        <img src="{{ asset('images/brand/alenkosa-wordmark.webp') }}" alt="Alenkosa" class="h-7 w-auto" width="664" height="176" decoding="async">
        <h1 class="mt-8 font-display text-3xl font-semibold text-ink">Masuk ke panel</h1>
        <p class="mt-2 text-sm text-slate">Kelola konten, portofolio, dan pesan.</p>

        @if ($errors->any())
            <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-ink">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input">
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-ink">Kata sandi</label>
                <input id="password" type="password" name="password" required class="form-input">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate">
                <input type="checkbox" name="remember" value="1" class="rounded border-ink/20">
                Ingat saya
            </label>
            <button type="submit" class="btn-primary w-full">Masuk</button>
        </form>
    </div>
</body>
</html>
