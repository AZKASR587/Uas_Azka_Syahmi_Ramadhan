<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Throwable;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::orderBy('id_produk', 'asc')->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        if ($request->has('harga')) {
            $request->merge([
                'harga' => preg_replace('/[^0-9]/', '', (string) $request->input('harga')),
            ]);
        }

        $validated = $request->validate([
            'id_produk'   => 'required|string|max:50|unique:produks,id_produk',
            'gambar'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
        ]);

        try {
            $gambarPath = $this->simpanGambar($request->file('gambar'));

            Produk::create([
                'id_produk'   => trim($validated['id_produk']),
                'gambar'      => $gambarPath,
                'nama_produk' => trim($validated['nama_produk']),
                'kategori'    => trim($validated['kategori']),
                'harga'       => (int) $validated['harga'],
                'stok'        => (int) $validated['stok'],
                'deskripsi'   => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            ]);

            return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan produk: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $produk = Produk::where('id_produk', $id)->firstOrFail();
        return view('admin.produk.show', compact('produk'));
    }

    public function edit(string $id)
    {
        $produk = Produk::where('id_produk', $id)->firstOrFail();
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, string $id)
    {
        $produk = Produk::where('id_produk', $id)->firstOrFail();

        if ($request->has('harga')) {
            $request->merge([
                'harga' => preg_replace('/[^0-9]/', '', (string) $request->input('harga')),
            ]);
        }

        $validated = $request->validate([
            'id_produk'   => [
                'required',
                'string',
                'max:50',
                Rule::unique('produks', 'id_produk')->ignore($produk->id_produk, 'id_produk'),
            ],
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
        ]);

        try {
            $data = [
                'id_produk'   => trim($validated['id_produk']),
                'nama_produk' => trim($validated['nama_produk']),
                'kategori'    => trim($validated['kategori']),
                'harga'       => (int) $validated['harga'],
                'stok'        => (int) $validated['stok'],
                'deskripsi'   => array_key_exists('deskripsi', $validated) && $validated['deskripsi'] !== null
                    ? trim($validated['deskripsi'])
                    : $produk->deskripsi,
            ];

            if ($request->hasFile('gambar')) {
                $gambarLama = $produk->gambar;
                $data['gambar'] = $this->simpanGambar($request->file('gambar'));
                $produk->update($data);
                $this->hapusGambar($gambarLama);
            } else {
                $produk->update($data);
            }

            return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui produk: ' . $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        $produk = Produk::where('id_produk', $id)->firstOrFail();

        try {
            $gambarLama = $produk->gambar;
            $produk->delete();
            $this->hapusGambar($gambarLama);

            return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    public function exportPdf()
    {
        $produks = Produk::orderBy('id_produk', 'asc')->get();

        $pdf = Pdf::loadView('admin.produk.pdf', compact('produks'))
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true);

        return $pdf->download('laporan-data-produk.pdf');
    }

    private function simpanGambar($file): string
    {
        $dir = public_path('images/produk');

        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
                throw new \RuntimeException('Tidak dapat membuat folder public/images/produk.');
            }
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = time() . '_' . uniqid() . '.' . $ext;
        $file->move($dir, $filename);

        return 'images/produk/' . $filename;
    }

    private function hapusGambar(?string $gambar): void
    {
        if (!$gambar) {
            return;
        }

        $cleanPath = ltrim($gambar, '/');
        $fullPath = public_path($cleanPath);

        if (file_exists($fullPath) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}