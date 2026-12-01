@extends('layouts.backend')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Edit Mahasiswa</h1>
                    <p class="text-secondary mb-0">
                        Perbarui data mahasiswa <strong>{{ $mahasiswa->nama }}</strong>.
                    </p>
                </div>

                <a href="{{ route('mahasiswa') }}" class="btn btn-outline-secondary">
                    &larr; Kembali
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    @include('partial.formmahasiswa', [
                        'action' => route('mahasiswa.update', $mahasiswa),
                        'formMethod' => 'PUT',
                        'mahasiswa' => $mahasiswa,
                        'buttonText' => 'Update Data',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
