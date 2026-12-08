<?php

namespace Tests\Feature;

use App\Models\MasterItem;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterItemPhotoTest extends TestCase
{
    use DatabaseTransactions;

    public function test_new_master_item_form_posts_a_photo_to_the_store_route(): void
    {
        $response = $this->get(route('master-items.create'));

        $response->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('action="'.route('master-items.store').'"', false);
    }

    public function test_uploaded_photo_is_saved_for_a_new_master_item(): void
    {
        File::ensureDirectoryExists(public_path('image'));
        $name = 'Upload test '.uniqid();
        $item = null;

        try {
            $response = $this->post(route('master-items.store'), [
                'nama' => $name,
                'harga_beli' => 1000,
                'laba' => 10,
                'supplier' => 'Tokopaedi',
                'jenis' => 'Obat',
                'foto' => UploadedFile::fake()->image('item-'.uniqid().'.jpg'),
            ]);

            $response->assertRedirect(route('master-items.index'));
            $item = MasterItem::where('nama', $name)->firstOrFail();

            $this->assertNotEmpty($item->foto);
            $this->assertFileExists(public_path('image'.DIRECTORY_SEPARATOR.$item->foto));
        } finally {
            if ($item && File::exists(public_path('image'.DIRECTORY_SEPARATOR.$item->foto))) {
                File::delete(public_path('image'.DIRECTORY_SEPARATOR.$item->foto));
            }
        }
    }

    public function test_edit_keeps_the_existing_photo_when_no_new_file_is_uploaded(): void
    {
        Storage::fake('public');
        $photoPath = 'master-items/existing.jpg';
        Storage::disk('public')->put($photoPath, 'existing photo');

        $item = MasterItem::create([
            'kode' => uniqid(),
            'nama' => 'Existing item '.uniqid(),
            'harga_beli' => 1000,
            'laba' => 10,
            'supplier' => 'Tokopaedi',
            'jenis' => 'Obat',
            'foto' => $photoPath,
        ]);

        $response = $this->put(route('master-items.update', $item->id), [
            'nama' => $item->nama,
            'harga_beli' => 1200,
            'laba' => 12,
            'supplier' => $item->supplier,
            'jenis' => $item->jenis,
        ]);

        $response->assertRedirect(route('master-items.index'));
        $this->assertSame($photoPath, $item->fresh()->foto);
        Storage::disk('public')->assertExists($photoPath);
    }
}
