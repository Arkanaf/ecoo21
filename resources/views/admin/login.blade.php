@extends('admin.layout')

@section('title','Login Admin')

@section('content')
    <div class="login-container">
        <div class="login-wrapper">
            <div class="login-header">
                <div class="login-logo">🏪</div>
                <h1>Admin Panel</h1>
                <p>Kelola Produk Galeri Eco 21</p>
            </div>

            <form method="POST" action="{{ route('admin.login.post') }}" class="login-form">
                @csrf
                
                @if($errors->any())
                    <div class="login-error">
                        <span>⚠️</span> {{ $errors->first() }}
                    </div>
                @endif

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required placeholder="Masukkan username...">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan password...">
                </div>

                <button type="submit" class="login-btn">Login ke Panel</button>

                <div class="login-hint">
                    <strong>Demo Credentials:</strong>
                    <div>Username: <code>admin</code></div>
                    <div>Password: <code>eco21</code></div>
                </div>
            </form>
        </div>
    </div>
@endsection
