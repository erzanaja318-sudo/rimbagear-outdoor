@extends('layouts.pelanggan')

@section('title', '403 Akses Ditolak - RimbaGear Outdoor')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 text-center">
        <div class="card border-0 shadow-sm p-5">
            <div class="display-1 fw-bold text-danger">403</div>
            <h3 class="fw-bold mb-2">Akses Ditolak</h3>
            <p class="text-muted mb-4">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
            </p>
            <div class="d-flex justify-content-center gap-2">
                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-rimba px-4">
                            <i class="bi bi-speedometer2 me-1"></i>Ke Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('katalog.index') }}" class="btn btn-rimba px-4">
                            <i class="bi bi-shop me-1"></i>Kembali ke Katalog
                        </a>
                    @endif
                @else
                    <a href="{{ route('katalog.index') }}" class="btn btn-rimba px-4">Kembali ke Beranda</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
