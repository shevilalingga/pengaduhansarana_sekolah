@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>

    @if($errors->any())
        <div class="alert">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label for="name">Nama</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>

        <label for="nis">NIS (Nomor Induk Siswa)</label>
        <input id="nis" type="text" name="nis" value="{{ old('nis') }}" required>

        <label for="kelas">Kelas</label>
        <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required placeholder="Contoh: 10A, 11B">

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <label for="password_confirmation">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>.</p>
@endsection