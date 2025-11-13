@extends('layouts.app')

@section('content')

{{-- Tombol Tambah Menu --}}
<a href="{{ route('menus.create') }}" class="btn btn-primary mb-4 w-100 w-md-auto">+ Tambah Menu Baru ke Dapur</a>

{{-- Pengecekan apakah ada data menu --}}
@if($menus->isEmpty())
    <div class="alert alert-info text-center shadow-sm">
        Ups! Belum ada menu istimewa di Dapur Rumahan saat ini. Mari kita buat menu pertama!
    </div>
@else
    {{-- Menggunakan Grid Bootstrap untuk tampilan Card --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @foreach($menus as $menu)
        <div class="col">
            <div class="card h-100 shadow">
                
                {{-- Badge Nomor Menu --}}
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="z-index: 1; padding: 0.6em; font-size: 0.9em;">
                    No. {{ $loop->iteration }}
                    <span class="visually-hidden">Menu Number</span>
                </span>
                
                {{-- Foto Menu --}}
                @if($menu->foto)
                    <img src="{{ asset('storage/'.$menu->foto) }}" class="card-img-top" alt="{{ $menu->nama_menu }}" style="height: 220px; object-fit: cover;">
                @else
                    {{-- Placeholder jika tidak ada foto --}}
                    <div class="bg-secondary bg-opacity-10 text-center d-flex align-items-center justify-content-center" style="height: 220px;">
                        <span class="text-muted fs-4">📷 Foto Masakan Belum Tersedia</span>
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    {{-- Nama Menu --}}
                    <h4 class="card-title text-center mb-2" style="color: #4c6d67; font-weight: 700;">{{ $menu->nama_menu }}</h4>
                    
                    {{-- Harga (Dibuat lebih menonjol) --}}
                    <div class="text-center mb-3">
                        <span class="badge rounded-pill bg-success p-2 fs-6" style="background-color: #d8572a !important;">
                            Harga Spesial: Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="mt-auto">
                        {{-- Aksi --}}
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-warning flex-fill">
                                <i class="bi bi-pencil-square"></i> ✏️ Ubah Resep
                            </a>

                            <form action="{{ route('menus.destroy', $menu->id) }}" method="POST"
                                class="d-inline flex-fill" onsubmit="return confirm('Yakin hapus menu {{ $menu->nama_menu }}? Proses ini tidak bisa dibatalkan!')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger w-100">
                                    <i class="bi bi-trash"></i> 🗑️ Buang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection