<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfilController extends Controller
{
    /**
     * Form profil perusahaan (data tunggal).
     */
    public function edit()
    {
        $profil = ProfilPerusahaan::ambil();

        return view('admin.profil.edit', compact('profil'));
    }

    /**
     * Perbarui profil perusahaan.
     */
    public function update(Request $request)
    {
        $validated = $this->validasi($request);

        $profil = ProfilPerusahaan::first();

        if ($request->hasFile('logo')) {
            if ($profil?->logo) {
                $this->hapusGambar($profil->logo);
            }
            $validated['logo'] = $this->simpanGambar($request);
        }

        ProfilPerusahaan::updateOrCreate(['id' => $profil?->id ?? 1], $validated);

        return redirect()->route('admin.profil.edit')->with('sukses', 'Profil perusahaan berhasil diperbarui.');
    }

    /**
     * Aturan validasi form profil.
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'            => ['required', 'string', 'min:3', 'max:100'],
            'tagline'         => ['nullable', 'string', 'max:150'],
            'deskripsi'       => ['nullable', 'string', 'max:2000'],
            'alamat'          => ['nullable', 'string', 'max:255'],
            'telepon'         => ['nullable', 'string', 'max:30'],
            'email'           => ['nullable', 'email', 'max:150'],
            'whatsapp'        => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'instagram'       => ['nullable', 'url', 'max:255'],
            'jam_operasional' => ['nullable', 'string', 'max:100'],
            'logo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama.required'     => 'Nama perusahaan wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'whatsapp.regex'    => 'WhatsApp hanya boleh berisi angka (format 62xxx).',
            'instagram.url'     => 'Instagram harus berupa URL yang valid.',
            'logo.image'        => 'File harus berupa gambar.',
            'logo.mimes'        => 'Format logo harus jpg, jpeg, png, atau webp.',
            'logo.max'          => 'Ukuran logo maksimal 2 MB.',
        ]);
    }

    /**
     * Simpan logo ke public/gambar/profil dan kembalikan path-nya.
     */
    private function simpanGambar(Request $request): string
    {
        $file = $request->file('logo');
        $nama = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('gambar/profil'), $nama);

        return 'gambar/profil/' . $nama;
    }

    /**
     * Hapus file gambar lama bila ada.
     */
    private function hapusGambar(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
