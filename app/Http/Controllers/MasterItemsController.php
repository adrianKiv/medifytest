<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use App\Models\KategoriItem;
use App\Exports\MasterItemsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function exportExcel()
    {
        return Excel::download(new MasterItemsExport, 'master-items.xlsx');
    }


    public function search(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['nullable', 'string'],
            'nama' => ['nullable', 'string'],
            'hargamin' => ['nullable', 'numeric', 'min:0'],
            'hargamax' => ['nullable', 'numeric', 'min:0'],
        ]);

        $data = MasterItem::query()
            ->with('kategoriItems')
            ->when($request->filled('kode'), fn ($query) => $query->where('kode', $validated['kode']))
            ->when($request->filled('nama'), fn ($query) => $query->where('nama', 'LIKE', '%' . $validated['nama'] . '%'))
            ->when($request->filled('hargamin'), fn ($query) => $query->where('harga_beli', '>=', $validated['hargamin']))
            ->when($request->filled('hargamax'), fn ($query) => $query->where('harga_beli', '<=', $validated['hargamax']))
            ->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')
            ->orderBy('id')
            ->get();

        $data->transform(function ($item) {
            $item->kategori = $item->kategoriItems
                ->pluck('nama')
                ->implode(', ');

            return $item;
        });

        return response()->json([
            'status' => 200,
            'data' => $data,
        ]);
    }

    public function create()
    {
        return view('master_items.form.index', [
            'item' => new MasterItem,
            'categories' => KategoriItem::orderBy('nama')->get(),
            'method' => 'new',
        ]);
    }

    public function edit($id)
    {
        return view('master_items.form.index', [
            'item' => MasterItem::findOrFail($id),
            'categories' => KategoriItem::orderBy('nama')->get(),
            'method' => 'edit',
        ]);
    }

    public function show($kode)
    {
        return view('master_items.single.index', [
            'data' => MasterItem::with('kategoriItems')->where('kode', $kode)->firstOrFail(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateItem($request, true);
        $item = new MasterItem;
        $item->kode = str_pad((string) (MasterItem::max('id') + 1), 5, '0', STR_PAD_LEFT);

        return $this->saveItem($request, $item, $validated);
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validateItem($request, false);

        $item = MasterItem::findOrFail($id);

        return $this->saveItem($request, $item, $validated);
    }

    private function validateItem(Request $request, bool $isNew): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'laba' => ['required', 'integer', 'min:0'],
            'supplier' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:255'],
            'foto' => [$isNew ? 'required' : 'nullable', 'image', 'max:5120'],
            'kategori_ids' => ['nullable', 'array'],
            'kategori_ids.*' => ['integer', 'distinct', 'exists:kategori_items,id'],
        ]);
    }


    private function saveItem(Request $request, MasterItem $item, array $validated)
    {
        $item->fill(collect($validated)->except(['foto', 'kategori_ids'])->all());
        $previousPhoto = $item->foto;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fileName = time() . '_' . $file->getClientOriginalName();

            // Simpan gambar ke public/image
            $file->move(public_path('image'), $fileName);

            // Simpan nama file ke database
            $item->foto = $fileName;
        }

        $item->save();
        $item->kategoriItems()->sync($validated['kategori_ids'] ?? []);

        // Hapus foto lama jika ada foto baru
        if ($previousPhoto && $previousPhoto !== $item->foto) {
            $oldPath = public_path('image/' . $previousPhoto);

            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        return redirect()->route('master-items.index');
    }


    public function destroy($id)
    {
        MasterItem::findOrFail($id)->delete();
        return redirect()->route('master-items.index');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }
}
