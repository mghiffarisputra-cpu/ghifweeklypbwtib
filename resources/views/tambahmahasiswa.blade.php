@extends('layouts.backend')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Tambah Mahasiswa</h1>
                    <p class="text-secondary mb-0">
                        Isi form berikut untuk menambahkan data mahasiswa baru.
                    </p>
                </div>

                <a href="{{ route('mahasiswa') }}" class="btn btn-outline-secondary">
                    &larr; Kembali
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    @include('partial.formmahasiswa', [
                        'action' => route('mahasiswa.store'),
                        'formMethod' => 'POST',
                        'mahasiswa' => null,
                        'buttonText' => 'Simpan Data',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
