<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    /**
     * Daftar layanan/produk.
     */
    public function index()
    {
        $data = Layanan::orderBy('nama')->paginate(10);

        return view('admin.layanan.index', compact('data'));
    }

    /**
     * Form tambah layanan.
     */
    public function create()
    {
        return view('admin.layanan.create');
    }

    /**
     * Simpan layanan baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->simpanGambar($request);
        }

        Layanan::create($validated);

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Form edit layanan.
     */
    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', ['layanan' => $layanan]);
    }

    /**
     * Perbarui layanan.
     */
    public function update(Request $request, Layanan $layanan)
    {
        $validated = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($layanan->gambar);
            $validated['gambar'] = $this->simpanGambar($request);
        }

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan berhasil diperbarui.');
    }

    /**
     * Hapus layanan beserta gambarnya.
     */
    public function destroy(Layanan $layanan)
    {
        $this->hapusGambar($layanan->gambar);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan berhasil dihapus.');
    }

    /**
     * Aturan validasi form layanan.
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'      => ['required', 'string', 'min:3', 'max:100'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:1000'],
            'harga'     => ['required', 'numeric', 'min:0', 'max:99999999'],
            'durasi'    => ['required', 'string', 'max:50'],
            'kategori'  => ['required', 'in:hardware,software'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama.required'      => 'Nama layanan wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.min'      => 'Deskripsi minimal 10 karakter.',
            'harga.required'     => 'Harga wajib diisi.',
            'harga.numeric'      => 'Harga harus berupa angka.',
            'harga.min'          => 'Harga tidak boleh negatif.',
            'durasi.required'    => 'Estimasi durasi wajib diisi.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'kategori.in'        => 'Kategori harus hardware atau software.',
            'gambar.image'       => 'File harus berupa gambar.',
            'gambar.mimes'       => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'         => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    /**
     * Simpan gambar ke public/gambar/layanan dan kembalikan path-nya.
     */
    private function simpanGambar(Request $request): string
    {
        $file = $request->file('gambar');
        $nama = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('gambar/layanan'), $nama);

        return 'gambar/layanan/' . $nama;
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
