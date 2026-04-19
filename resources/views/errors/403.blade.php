@extends('layouts.app')
@section('title', 'Akses Ditolak')

@section('content')
    <div class="text-center py-5">
        <i class="bi bi-shield-x display-1 text-danger"></i>
        <h2 class="mt-3">Akses Ditolak</h2>
        <p class="text-muted">Kamu tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
    </div>
@endsection