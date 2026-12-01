<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa', [
            'mahasiswas' => Mahasiswa::latest()->get(),
        ]);
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        $validated['foto'] = $request->hasFile('foto')
            ? $request->file('foto')->store('mahasiswa', 'public')
            : null;

        Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('editmahasiswa', [
            'mahasiswa' => $mahasiswa,
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $this->validateData($request, $mahasiswa);

        if ($request->hasFile('foto')) {
            $this->deleteFoto($mahasiswa->foto);

            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        } else {
            unset($validated['foto']);
        }

        $mahasiswa->update($validated);

        return redirect()
            ->route('mahasiswa')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $this->deleteFoto($mahasiswa->foto);

        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    /**
     * Validasi data mahasiswa untuk proses tambah dan edit.
     */
    private function validateData(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        return $request->validate([
            'nim' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa?->id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
            'prodi.required' => 'Program studi wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'nomor_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'email.email' => 'Format email tidak valid.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }

    /**
     * Hapus file foto dari storage jika ada.
     */
    private function deleteFoto(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
