<?php

namespace Tests\Feature;

use App\Exports\ProductsExport;
use Illuminate\Database\Eloquent\Builder;
use Tests\TestCase;

class ProductExportTest extends TestCase
{
    public function test_export_uses_an_eloquent_query_and_declares_product_columns(): void
    {
        $export = new ProductsExport;

        $this->assertInstanceOf(Builder::class, $export->query());
        $this->assertSame(
            ['ID', 'Name', 'Category', 'Description', 'Price', 'Stock', 'Enabled', 'Created At'],
            $export->headings(),
        );
    }
}
