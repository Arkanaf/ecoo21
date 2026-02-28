@extends('admin.layout')

@section('title','Dashboard')

@section('content')
    <div class="dashboard-header">
        <div>
            <h2>Dashboard</h2>
            <p class="breadcrumb">Home > Dashboard</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-primary-admin">
            <span>➕</span> Produk Baru
        </a>
    </div>

    <div class="dashboard-grid">
        <div class="stat-card-admin">
            <div class="stat-icon products">📦</div>
            <div class="stat-content">
                <h3>Total Produk</h3>
                <p class="stat-number">{{ \App\Models\Product::count() }}</p>
            </div>
        </div>

        <div class="stat-card-admin">
            <div class="stat-icon">👥</div>
            <div class="stat-content">
                <h3>Pengunjung</h3>
                <p class="stat-number">10,249</p>
            </div>
        </div>

        <div class="stat-card-admin">
            <div class="stat-icon">⭐</div>
            <div class="stat-content">
                <h3>Rating</h3>
                <p class="stat-number">4.8/5.0</p>
            </div>
        </div>

        <div class="stat-card-admin">
            <div class="stat-icon">📊</div>
            <div class="stat-content">
                <h3>Status</h3>
                <p class="stat-number" style="color: #059669;">Aktif</p>
            </div>
        </div>
    </div>

    <div class="dashboard-actions">
        <a href="{{ route('admin.products.index') }}" class="action-btn">
            <span>📋</span>
            <div>
                <h4>Kelola Produk</h4>
                <p>Tambah, edit, atau hapus produk</p>
            </div>
        </a>

        <a href="{{ route('admin.logout') }}" class="action-btn logout" onclick="return confirm('Yakin ingin logout?')">
            <span>🚪</span>
            <div>
                <h4>Logout</h4>
                <p>Keluar dari panel admin</p>
            </div>
        </a>
    </div>
@endsection
