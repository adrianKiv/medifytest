<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriItemsController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'kode' => ['nullable', 'string', 'max:100'],
        ]);

        $kategoriItems = KategoriItem::query()
            ->withCount('masterItems')
            ->when($request->filled('nama'), fn ($query) => $query->where('nama', 'LIKE', '%'.$validated['nama'].'%'))
            ->when($request->filled('kode'), fn ($query) => $query->where('kode', 'LIKE', '%'.$validated['kode'].'%'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('kategori_items.index', compact('kategoriItems'));
    }

    public function create()
    {
        return view('kategori_items.form', [
            'kategoriItem' => new KategoriItem,
        ]);
    }

    public function store(Request $request)
    {
        KategoriItem::create($this->validateKategori($request));

        return redirect()
            ->route('kategori-items.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(KategoriItem $kategoriItem)
    {
        $kategoriItem->load([
            'masterItems' => fn ($query) => $query->orderBy('nama'),
        ]);

        return view('kategori_items.show', compact('kategoriItem'));
    }

    public function downloadPdf(KategoriItem $kategoriItem)
    {
        $kategoriItem->load([
            'masterItems' => fn ($query) => $query->orderBy('nama'),
        ]);

        return Pdf::loadView('kategori_items.pdf', [
            'kategoriItem' => $kategoriItem,
            'printedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('kategori-'.$kategoriItem->id.'.pdf');
    }

    public function edit(KategoriItem $kategoriItem)
    {
        return view('kategori_items.form', compact('kategoriItem'));
    }

    public function update(Request $request, KategoriItem $kategoriItem)
    {
        $kategoriItem->update($this->validateKategori($request, $kategoriItem));

        return redirect()
            ->route('kategori-items.show', $kategoriItem)
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriItem $kategoriItem)
    {
        $kategoriItem->delete();

        return redirect()
            ->route('kategori-items.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function validateKategori(Request $request, ?KategoriItem $kategoriItem = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori_items', 'kode')->ignore($kategoriItem?->id),
            ],
        ]);
    }
}
