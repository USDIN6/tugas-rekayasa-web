<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    /**
     * Daftar foto galeri.
     */
    public function index()
    {
        $data = Galeri::latest()->paginate(12);

        return view('admin.galeri.index', compact('data'));
    }

    /**
     * Form tambah foto.
     */
    public function create()
    {
        return view('admin.galeri.create');
    }

    /**
     * Simpan foto galeri baru (upload wajib).
     */
    public function store(Request $request)
    {
        $validated = $this->validasi($request, wajibGambar: true);

        $validated['gambar'] = $this->simpanGambar($request);

        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Form edit foto.
     */
    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', ['galeri' => $galeri]);
    }

    /**
     * Perbarui foto galeri.
     */
    public function update(Request $request, Galeri $galeri)
    {
        $validated = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($galeri->gambar);
            $validated['gambar'] = $this->simpanGambar($request);
        }

        $galeri->update($validated);

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Hapus foto galeri beserta filenya.
     */
    public function destroy(Galeri $galeri)
    {
        $this->hapusGambar($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto galeri berhasil dihapus.');
    }

    /**
     * Aturan validasi form galeri.
     */
    private function validasi(Request $request, bool $wajibGambar = false): array
    {
        $aturanGambar = $wajibGambar
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return $request->validate([
            'judul'      => ['required', 'string', 'min:3', 'max:100'],
            'kategori'   => ['required', 'in:Cleaning,Hardware,Software'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'gambar'     => $aturanGambar,
        ], [
            'judul.required'    => 'Judul foto wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in'       => 'Kategori harus Cleaning, Hardware, atau Software.',
            'gambar.required'   => 'Foto wajib diunggah.',
            'gambar.image'      => 'File harus berupa gambar.',
            'gambar.mimes'      => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    /**
     * Simpan gambar ke public/gambar/galeri dan kembalikan path-nya.
     */
    private function simpanGambar(Request $request): string
    {
        $file = $request->file('gambar');
        $nama = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('gambar/galeri'), $nama);

        return 'gambar/galeri/' . $nama;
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
