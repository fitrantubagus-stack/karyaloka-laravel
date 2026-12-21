<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const PROTECTED_FILES = [
        'noimage.png',
        'noimage.svg',
        'operator-login-illustration.jpg',
        'seed-parka.jpg',
        'seed-sling.jpg',
        'seed-wallet.jpg',
        'seed-tote.jpg',
        'seed-hoodie.jpg',
        'seed-sneaker.jpg',
        'seed-cap.jpg',
        'seed-backpack.jpg',
        'seed-vest.jpg',
        'seed-parka.svg',
        'seed-sling.svg',
        'seed-wallet.svg',
        'seed-tote.svg',
        'seed-hoodie.svg',
        'seed-sneaker.svg',
        'seed-cap.svg',
        'seed-backpack.svg',
        'seed-vest.svg',
    ];

    public function dashboard(): View
    {
        $totalProduk = Product::count();
        $totalStok = (int) Product::sum('stok');
        $nilaiKatalog = (int) Product::selectRaw('COALESCE(SUM(harga * stok), 0) as total')->value('total');
        $stokMenipisCount = Product::where('stok', '<=', 5)->count();

        $categoryBreakdown = collect(Product::CATEGORIES)->map(function (string $cat) {
            $items = Product::where('kategori', $cat)->get();
            return [
                'nama' => $cat,
                'jumlah_sku' => $items->count(),
                'total_stok' => (int) $items->sum('stok'),
                'nilai' => (int) $items->sum(fn ($p) => $p->harga * $p->stok),
            ];
        });

        $maxStokCat = max(1, (int) $categoryBreakdown->max('total_stok'));
        $lowStockProducts = Product::where('stok', '<=', 8)->orderBy('stok', 'asc')->take(5)->get();
        $recentProducts = Product::latest()->take(4)->get();

        return view('dashboard', [
            'stats' => [
                'totalProduk' => $totalProduk,
                'totalStok' => $totalStok,
                'nilaiKatalog' => $nilaiKatalog,
                'stokMenipis' => $stokMenipisCount,
            ],
            'categoryBreakdown' => $categoryBreakdown,
            'maxStokCat' => $maxStokCat,
            'lowStockProducts' => $lowStockProducts,
            'recentProducts' => $recentProducts,
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $sort = (string) $request->query('sort', 'terbaru');
        $filterStok = (string) $request->query('stok', '');

        $query = Product::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($kategori !== '' && in_array($kategori, Product::CATEGORIES, true)) {
            $query->where('kategori', $kategori);
        }

        if ($filterStok === 'menipis') {
            $query->where('stok', '<=', 5);
        }

        match ($sort) {
            'termurah' => $query->orderBy('harga', 'asc'),
            'termahal' => $query->orderBy('harga', 'desc'),
            'stok' => $query->orderBy('stok', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(9)->withQueryString();

        $totalProduk = Product::count();
        $totalStok = (int) Product::sum('stok');
        $nilaiKatalog = (int) Product::selectRaw('COALESCE(SUM(harga * stok), 0) as total')->value('total');
        $stokMenipis = Product::where('stok', '<=', 5)->count();

        return view('products.index', [
            'products' => $products,
            'categories' => Product::CATEGORIES,
            'search' => $search,
            'selectedKategori' => $kategori,
            'selectedSort' => $sort,
            'filterStok' => $filterStok,
            'stats' => [
                'totalProduk' => $totalProduk,
                'totalStok' => $totalStok,
                'nilaiKatalog' => $nilaiKatalog,
                'stokMenipis' => $stokMenipis,
            ],
        ]);
    }

    public function create(): View
    {
        return view('products.create', [
            'categories' => Product::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'harga' => preg_replace('/[^0-9]/', '', (string) $request->input('harga')),
        ]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:160'],
            'kategori' => ['required', 'string', Rule::in(Product::CATEGORIES)],
            'harga' => ['required', 'integer', 'min:1000'],
            'stok' => ['required', 'integer', 'min:0', 'max:99999'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.min' => 'Harga minimal Rp 1.000.',
            'foto.required' => 'Foto produk wajib diunggah.',
            'foto.image' => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $foto = $request->file('foto');
        $filename = $foto->hashName();
        $foto->storeAs('', $filename, 'public');

        Product::create([
            'nama' => $validated['nama'],
            'kategori' => $validated['kategori'],
            'harga' => (int) $validated['harga'],
            'stok' => (int) $validated['stok'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $filename,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk "' . $validated['nama'] . '" berhasil ditambahkan ke katalog.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Product::CATEGORIES,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->merge([
            'harga' => preg_replace('/[^0-9]/', '', (string) $request->input('harga')),
        ]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:160'],
            'kategori' => ['required', 'string', Rule::in(Product::CATEGORIES)],
            'harga' => ['required', 'integer', 'min:1000'],
            'stok' => ['required', 'integer', 'min:0', 'max:99999'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $filename = $product->foto;

        if ($request->hasFile('foto')) {
            $this->deleteStoredPhotoIfSafe($product->foto);

            $foto = $request->file('foto');
            $filename = $foto->hashName();
            $foto->storeAs('', $filename, 'public');
        }

        $product->update([
            'nama' => $validated['nama'],
            'kategori' => $validated['kategori'],
            'harga' => (int) $validated['harga'],
            'stok' => (int) $validated['stok'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $filename,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Perubahan pada "' . $product->nama . '" berhasil disimpan.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $nama = $product->nama;
        $this->deleteStoredPhotoIfSafe($product->foto);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk "' . $nama . '" telah dihapus dari katalog.');
    }

    private function deleteStoredPhotoIfSafe(?string $foto): void
    {
        if (! $foto || in_array($foto, self::PROTECTED_FILES, true)) {
            return;
        }

        if (Storage::disk('public')->exists($foto)) {
            Storage::disk('public')->delete($foto);
        }
    }
}
