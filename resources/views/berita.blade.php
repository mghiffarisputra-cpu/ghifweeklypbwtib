@extends('layouts.main')

@section('title', 'Berita - Portofolio M Ghiffari')

@section('content')
<style>
    .berita-header-box {
        background: linear-gradient(135deg, #eaf3ff, #ffffff);
        border: 1px solid #e5eaf1;
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 36px;
        box-shadow: 0 4px 16px rgba(23, 43, 77, 0.04);
    }

    .berita-card {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 16px;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .berita-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(23, 43, 77, 0.08) !important;
        border-color: rgba(36, 120, 242, 0.3);
    }

    .berita-badge {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
        letter-spacing: 0.3px;
    }
</style>

<section class="section-space">
    <div class="container">
        <div class="berita-header-box">
            <h1 class="fw-bold mb-1">Berita dan Artikel</h1>

            <p class="text-secondary mb-0">
                Kumpulan cerita dan artikel seputar Spider-Man, Avengers, dan para superhero lainnya.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($beritas as $berita)
                <div class="col-md-6 col-lg-4">
                    <div class="card berita-card h-100 shadow-sm">
                        <div class="card-body p-4 d-flex flex-column">
                            <div>
                                <span class="badge text-bg-primary berita-badge mb-3">
                                    Berita
                                </span>
                            </div>

                            <h2 class="h5 fw-bold mb-2">{{ $berita->judul }}</h2>

                            <p class="text-secondary mb-3" style="line-height: 1.65;">
                                {{ Illuminate\Support\Str::limit($berita->konten, 160) }}
                            </p>

                            <div class="mt-auto d-flex justify-content-between small text-secondary">
                                <span>{{ $berita->penulis }}</span>
                                <span>{{ optional($berita->created_at)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        Belum ada berita yang tersimpan.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
