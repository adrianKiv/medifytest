<?php

namespace Tests\Feature;

use App\Models\KategoriItem;
use App\Models\MasterItem;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class KategoriItemsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_index_can_filter_categories_by_name_and_code(): void
    {
        $matching = KategoriItem::create([
            'nama' => 'Antibiotik '.uniqid(),
            'kode' => 'AB-'.uniqid(),
        ]);
        $other = KategoriItem::create([
            'nama' => 'Vitamin '.uniqid(),
            'kode' => 'VT-'.uniqid(),
        ]);

        $response = $this->get(route('kategori-items.index', [
            'nama' => 'Antibiotik',
            'kode' => 'AB-',
        ]));

        $response->assertOk()
            ->assertSee($matching->nama)
            ->assertDontSee($other->nama);
    }

    public function test_category_detail_lists_its_related_master_items(): void
    {
        $kategoriItem = KategoriItem::create([
            'nama' => 'Detail category '.uniqid(),
            'kode' => 'DT-'.uniqid(),
        ]);
        $item = $this->createMasterItem();
        $item->kategoriItems()->attach($kategoriItem);

        $response = $this->get(route('kategori-items.show', $kategoriItem));

        $response->assertOk()
            ->assertSee($kategoriItem->nama)
            ->assertSee($item->nama)
            ->assertSee($item->kode);
    }

    public function test_category_pdf_download_includes_category_and_item_data(): void
    {
        $kategoriItem = KategoriItem::create([
            'nama' => 'PDF category '.uniqid(),
            'kode' => 'PDF-'.uniqid(),
        ]);
        $item = $this->createMasterItem();
        $item->kategoriItems()->attach($kategoriItem);
        $kategoriItem->load('masterItems');
        $printedAt = now();

        $html = view('kategori_items.pdf', compact('kategoriItem', 'printedAt'))->render();

        $this->assertStringContainsString($kategoriItem->nama, $html);
        $this->assertStringContainsString($kategoriItem->kode, $html);
        $this->assertStringContainsString($item->nama, $html);
        $this->assertStringContainsString($printedAt->format('d-m-Y H:i:s'), $html);

        $response = $this->get(route('kategori-items.pdf', $kategoriItem));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_master_item_form_can_sync_multiple_categories(): void
    {
        $firstCategory = KategoriItem::create([
            'nama' => 'First category '.uniqid(),
            'kode' => 'FC-'.uniqid(),
        ]);
        $secondCategory = KategoriItem::create([
            'nama' => 'Second category '.uniqid(),
            'kode' => 'SC-'.uniqid(),
        ]);
        $item = $this->createMasterItem();

        $this->get(route('master-items.edit', $item))
            ->assertOk()
            ->assertSee('name="kategori_ids[]"', false)
            ->assertSee($firstCategory->nama)
            ->assertSee($secondCategory->nama);

        $response = $this->put(route('master-items.update', $item), [
            'nama' => $item->nama,
            'harga_beli' => $item->harga_beli,
            'laba' => $item->laba,
            'supplier' => $item->supplier,
            'jenis' => $item->jenis,
            'kategori_ids' => [$firstCategory->id, $secondCategory->id],
        ]);

        $response->assertRedirect(route('master-items.index'));
        $this->assertEqualsCanonicalizing(
            [$firstCategory->id, $secondCategory->id],
            $item->fresh()->kategoriItems()->pluck('kategori_items.id')->all()
        );
    }

    public function test_category_can_be_created_and_updated(): void
    {
        $code = 'CR-'.uniqid();

        $this->post(route('kategori-items.store'), [
            'nama' => 'Created category',
            'kode' => $code,
        ])->assertRedirect(route('kategori-items.index'));

        $kategoriItem = KategoriItem::where('kode', $code)->firstOrFail();

        $this->put(route('kategori-items.update', $kategoriItem), [
            'nama' => 'Updated category',
            'kode' => $code,
        ])->assertRedirect(route('kategori-items.show', $kategoriItem));

        $this->assertSame('Updated category', $kategoriItem->fresh()->nama);
    }

    private function createMasterItem(): MasterItem
    {
        return MasterItem::create([
            'kode' => uniqid(),
            'nama' => 'Master item '.uniqid(),
            'harga_beli' => 1000,
            'laba' => 10,
            'supplier' => 'Tokopaedi',
            'jenis' => 'Obat',
        ]);
    }
}
