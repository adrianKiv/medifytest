<?php

namespace Tests\Feature;

use App\Models\MasterItem;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MasterItemPriceFilterTest extends TestCase
{
    use DatabaseTransactions;

    public function test_minimum_price_works_without_a_maximum(): void
    {
        $prefix = 'MinFilter'.uniqid();
        $this->createItems($prefix);

        $response = $this->getJson(route('master-items.search', [
            'nama' => $prefix,
            'hargamin' => 200,
        ]));

        $response->assertOk();
        $this->assertSame(
            [$prefix.'-200', $prefix.'-300'],
            $response->json('data.*.nama')
        );
    }

    public function test_maximum_price_works_without_a_minimum(): void
    {
        $prefix = 'MaxFilter'.uniqid();
        $this->createItems($prefix);

        $response = $this->getJson(route('master-items.search', [
            'nama' => $prefix,
            'hargamax' => 200,
        ]));

        $response->assertOk();
        $this->assertSame(
            [$prefix.'-100', $prefix.'-200'],
            $response->json('data.*.nama')
        );
    }

    public function test_minimum_and_maximum_prices_are_applied_together(): void
    {
        $prefix = 'RangeFilter'.uniqid();
        $this->createItems($prefix);

        $response = $this->getJson(route('master-items.search', [
            'nama' => $prefix,
            'hargamin' => 150,
            'hargamax' => 250,
        ]));

        $response->assertOk();
        $this->assertSame([$prefix.'-200'], $response->json('data.*.nama'));
    }

    private function createItems(string $prefix): void
    {
        foreach ([100, 200, 300] as $price) {
            MasterItem::create([
                'kode' => uniqid(),
                'nama' => $prefix.'-'.$price,
                'harga_beli' => $price,
                'laba' => 10,
                'supplier' => 'Tokopaedi',
                'jenis' => 'Obat',
            ]);
        }
    }
}
