@php
    $mahasiswa = $mahasiswa ?? null;
    $formMethod = $formMethod ?? 'POST';
    $buttonText = $buttonText ?? 'Simpan Data';
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if (strtoupper($formMethod) !== 'POST')
        @method($formMethod)
    @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nim" class="form-label fw-semibold">NIM</label>
            <input
                type="text"
                class="form-control @error('nim') is-invalid @enderror"
                id="nim"
                name="nim"
                value="{{ old('nim', $mahasiswa?->nim) }}"
                placeholder="Contoh: 13242520064"
                required>

            @error('nim')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
            <input
                type="text"
                class="form-control @error('nama') is-invalid @enderror"
                id="nama"
                name="nama"
                value="{{ old('nama', $mahasiswa?->nama) }}"
                placeholder="Nama lengkap mahasiswa"
                required>

            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="prodi" class="form-label fw-semibold">Program Studi</label>
            <input
                type="text"
                class="form-control @error('prodi') is-invalid @enderror"
                id="prodi"
                name="prodi"
                value="{{ old('prodi', $mahasiswa?->prodi) }}"
                placeholder="Contoh: Teknologi Informasi"
                required>

            @error('prodi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
            <select
                class="form-select @error('jenis_kelamin') is-invalid @enderror"
                id="jenis_kelamin"
                name="jenis_kelamin"
                required>
                <option value="" disabled @selected(! old('jenis_kelamin', $mahasiswa?->jenis_kelamin))>
                    -- Pilih jenis kelamin --
                </option>
                <option value="Laki-laki" @selected(old('jenis_kelamin', $mahasiswa?->jenis_kelamin) === 'Laki-laki')>
                    Laki-laki
                </option>
                <option value="Perempuan" @selected(old('jenis_kelamin', $mahasiswa?->jenis_kelamin) === 'Perempuan')>
                    Perempuan
                </option>
            </select>

            @error('jenis_kelamin')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="nomor_hp" class="form-label fw-semibold">Nomor HP <span class="text-secondary">(opsional)</span></label>
            <input
                type="text"
                class="form-control @error('nomor_hp') is-invalid @enderror"
                id="nomor_hp"
                name="nomor_hp"
                value="{{ old('nomor_hp', $mahasiswa?->nomor_hp) }}"
                placeholder="Contoh: 081234567890">

            @error('nomor_hp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="email" class="form-label fw-semibold">Email <span class="text-secondary">(opsional)</span></label>
            <input
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                id="email"
                name="email"
                value="{{ old('email', $mahasiswa?->email) }}"
                placeholder="Contoh: mahasiswa@example.com">

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 mb-3">
            <label for="alamat" class="form-label fw-semibold">Alamat <span class="text-secondary">(opsional)</span></label>
            <textarea
                class="form-control @error('alamat') is-invalid @enderror"
                id="alamat"
                name="alamat"
                rows="3"
                placeholder="Alamat tempat tinggal">{{ old('alamat', $mahasiswa?->alamat) }}</textarea>

            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 mb-4">
            <label for="foto" class="form-label fw-semibold">Foto <span class="text-secondary">(opsional)</span></label>

            @if ($mahasiswa?->foto_url)
                <div class="d-flex align-items-center gap-3 mb-2">
                    <img
                        src="{{ $mahasiswa->foto_url }}"
                        alt="Foto {{ $mahasiswa->nama }}"
                        width="80"
                        height="80"
                        class="rounded-circle border"
                        style="object-fit: cover;">

                    <span class="text-secondary small">Foto saat ini</span>
                </div>
            @endif

            <input
                type="file"
                class="form-control @error('foto') is-invalid @enderror"
                id="foto"
                name="foto"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <div class="form-text">
                @if ($mahasiswa)
                    Kosongkan jika tidak ingin mengubah foto.
                @endif
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </div>

            @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            {{ $buttonText }}
        </button>

        <a href="{{ route('mahasiswa') }}" class="btn btn-light border">
            Batal
        </a>
    </div>
</form>
