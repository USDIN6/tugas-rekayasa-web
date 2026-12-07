<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    /**
     * Daftar artikel.
     */
    public function index()
    {
        $data = Artikel::latest()->paginate(10);

        return view('admin.artikel.index', compact('data'));
    }

    /**
     * Form tambah artikel.
     */
    public function create()
    {
        return view('admin.artikel.create');
    }

    /**
     * Simpan artikel baru, termasuk upload gambar.
     */
    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        $validated['slug'] = $this->slugUnik($validated['judul']);
        $validated['published_at'] = $validated['status'] === 'publikasi' ? now() : null;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->simpanGambar($request);
        }

        Artikel::create($validated);

        return redirect()->route('admin.artikel.index')->with('sukses', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Form edit artikel.
     */
    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', ['artikel' => $artikel]);
    }

    /**
     * Perbarui artikel.
     */
    public function update(Request $request, Artikel $artikel)
    {
        $validated = $this->validasi($request);

        // Slug hanya berubah kalau judul diganti.
        if ($validated['judul'] !== $artikel->judul) {
            $validated['slug'] = $this->slugUnik($validated['judul'], $artikel->id);
        }

        // Saat pertama kali dipublikasi, catat waktunya.
        if ($validated['status'] === 'publikasi' && ! $artikel->published_at) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($artikel->gambar);
            $validated['gambar'] = $this->simpanGambar($request);
        }

        $artikel->update($validated);

        return redirect()->route('admin.artikel.index')->with('sukses', 'Artikel berhasil diperbarui.');
    }

    /**
     * Hapus artikel beserta gambarnya.
     */
    public function destroy(Artikel $artikel)
    {
        $this->hapusGambar($artikel->gambar);
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('sukses', 'Artikel berhasil dihapus.');
    }

    /**
     * Aturan validasi form artikel.
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul'     => ['required', 'string', 'min:5', 'max:150'],
            'kategori'  => ['nullable', 'string', 'max:50'],
            'ringkasan' => ['nullable', 'string', 'max:300'],
            'isi'       => ['required', 'string', 'min:20'],
            'status'    => ['required', 'in:draft,publikasi'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.min'      => 'Judul minimal 5 karakter.',
            'isi.required'   => 'Isi artikel wajib diisi.',
            'isi.min'        => 'Isi artikel minimal 20 karakter.',
            'status.in'      => 'Status harus draft atau publikasi.',
            'gambar.image'   => 'File harus berupa gambar.',
            'gambar.mimes'   => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'     => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    /**
     * Simpan gambar ke public/gambar/artikel dan kembalikan path-nya.
     */
    private function simpanGambar(Request $request): string
    {
        $file = $request->file('gambar');
        $nama = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('gambar/artikel'), $nama);

        return 'gambar/artikel/' . $nama;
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

    /**
     * Slug unik dari judul (tambah akhiran bila sudah dipakai).
     */
    private function slugUnik(string $judul, ?int $abaikanId = null): string
    {
        $slug = $dasar = Str::slug($judul);
        $i = 1;

        while (Artikel::where('slug', $slug)->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))->exists()) {
            $slug = $dasar . '-' . ++$i;
        }

        return $slug;
    }
}
