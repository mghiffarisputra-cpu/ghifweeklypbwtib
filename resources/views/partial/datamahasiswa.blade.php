@if ($mahasiswas->isEmpty())
    <div class="alert alert-info mb-0">
        Belum ada data mahasiswa. Klik tombol <strong>Tambah Mahasiswa</strong> untuk menambahkan data.
    </div>
@else
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="text-center" style="width: 60px;">No</th>
                            <th scope="col" class="text-center">Foto</th>
                            <th scope="col">NIM</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Program Studi</th>
                            <th scope="col">Jenis Kelamin</th>
                            <th scope="col">No. HP</th>
                            <th scope="col">Email</th>
                            <th scope="col">Alamat</th>
                            <th scope="col" class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($mahasiswas as $mahasiswa)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>

                                <td class="text-center">
                                    @if ($mahasiswa->foto_url)
                                        <img
                                            src="{{ $mahasiswa->foto_url }}"
                                            alt="Foto {{ $mahasiswa->nama }}"
                                            width="42"
                                            height="42"
                                            class="rounded-circle border"
                                            style="object-fit: cover;">
                                    @else
                                        <span
                                            class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-secondary"
                                            style="width: 42px; height: 42px; font-size: 18px;">
                                            👤
                                        </span>
                                    @endif
                                </td>

                                <td class="fw-semibold">{{ $mahasiswa->nim }}</td>
                                <td>{{ $mahasiswa->nama }}</td>
                                <td>{{ $mahasiswa->prodi }}</td>
                                <td>{{ $mahasiswa->jenis_kelamin }}</td>
                                <td>{{ $mahasiswa->nomor_hp ?: '-' }}</td>
                                <td>{{ $mahasiswa->email ?: '-' }}</td>
                                <td>{{ $mahasiswa->alamat ?: '-' }}</td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('mahasiswa.destroy', $mahasiswa) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white text-secondary small py-3">
            Total: {{ $mahasiswas->count() }} mahasiswa
        </div>
    </div>
@endif
