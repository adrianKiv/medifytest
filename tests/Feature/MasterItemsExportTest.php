<?php

namespace Tests\Feature;

use App\Exports\MasterItemsExport;
use App\Models\KategoriItem;
use App\Models\MasterItem;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class MasterItemsExportTest extends TestCase
{
    use DatabaseTransactions;

    public function test_master_items_can_be_downloaded_as_excel_with_required_columns_and_data(): void
    {
        Excel::fake();

        $categoryOne = KategoriItem::create([
            'nama' => 'Kategori satu '.uniqid(),
            'kode' => 'K1-'.uniqid(),
        ]);
        $categoryTwo = KategoriItem::create([
            'nama' => 'Kategori dua '.uniqid(),
            'kode' => 'K2-'.uniqid(),
        ]);
        $item = MasterItem::create([
            'kode' => uniqid(),
            'nama' => 'Item export '.uniqid(),
            'harga_beli' => 1000,
            'laba' => 15,
            'supplier' => 'Tokopaedi',
            'jenis' => 'Obat',
        ]);
        $item->kategoriItems()->attach([$categoryOne->id, $categoryTwo->id]);

        $response = $this->get(route('master-items.export'));

        $response->assertOk();
        Excel::assertDownloaded('master-items.xlsx', function (MasterItemsExport $export) use ($item, $categoryOne, $categoryTwo) {
            $this->assertSame([
                'No',
                'Nama kategori (pisah koma)',
                'Nama item',
                'Nama supplier',
                'Harga',
                'Laba',
                'Harga jual',
            ], $export->headings());

            $exportedItem = $export->collection()->firstWhere('id', $item->id);

            $this->assertNotNull($exportedItem);
            $this->assertSame([
                1,
                $categoryOne->nama.', '.$categoryTwo->nama,
                $item->nama,
                $item->supplier,
                1000,
                15,
                1150,
            ], $export->map($exportedItem));

            return true;
        });
    }
}
