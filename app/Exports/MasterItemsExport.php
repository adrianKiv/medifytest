<?php

namespace App\Exports;

use App\Models\MasterItem;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterItemsExport implements FromCollection, WithHeadings, WithMapping
{
    private int $rowNumber = 1;

    public function collection(): Collection
    {
        return MasterItem::with('kategoriItems')
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama kategori (pisah koma)',
            'Nama item',
            'Nama supplier',
            'Harga',
            'Laba',
            'Harga jual',
        ];
    }

    public function map($item): array
    {
        return [
            $this->rowNumber++,
            $item->kategoriItems->sortBy('id')->pluck('nama')->implode(', '),
            $item->nama,
            $item->supplier,
            $item->harga_beli,
            $item->laba,
            (int) round($item->harga_beli + ($item->harga_beli * $item->laba / 100)),
        ];
    }
}
