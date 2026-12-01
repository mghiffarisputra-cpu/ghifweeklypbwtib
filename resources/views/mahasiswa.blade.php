@extends('layouts.backend')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Data Mahasiswa</h1>
            <p class="text-secondary mb-0">
                Daftar mahasiswa yang tersimpan di database.
            </p>
        </div>

        <a href="{{ route('mahasiswa.tambah') }}" class="btn btn-primary px-4">
            + Tambah Mahasiswa
        </a>
    </div>

    @include('partial.datamahasiswa', ['mahasiswas' => $mahasiswas])
@endsection
