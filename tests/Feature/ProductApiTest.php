<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_product_list_filters_category_and_includes_category_details(): void
    {
        Sanctum::actingAs(User::factory()->create(['is_admin' => true]));
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id, 'name' => 'Filtered item']);
        Product::factory()->create(['name' => 'Other item']);

        $this->getJson('/api/v1/products?category_id='.$category->id)
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Filtered item')
            ->assertJsonPath('data.0.category.id', $category->id)
            ->assertJsonPath('data.0.category.name', $category->name)
            ->assertJsonCount(1, 'data');
    }

    public function test_api_create_detail_and_bulk_delete_are_admin_only_and_soft_delete(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs(User::factory()->create(['is_admin' => true]));

        $response = $this->postJson('/api/v1/products', [
            'name' => 'API Product',
            'category_id' => $category->id,
            'price' => 10.50,
            'stock' => 5,
        ])->assertCreated();

        $productId = $response->json('data.id');
        $this->getJson('/api/v1/products/'.$productId)->assertOk()->assertJsonPath('data.category.name', $category->name);
        $this->postJson('/api/v1/products/bulk-delete', ['ids' => [$productId]])->assertOk()->assertJsonPath('deleted_count', 1);
        $this->assertSoftDeleted('products', ['id' => $productId]);
    }

    public function test_api_rejects_unauthenticated_and_non_admin_users(): void
    {
        $this->getJson('/api/v1/products')->assertUnauthorized();
        Sanctum::actingAs(User::factory()->create(['is_admin' => false]));
        $this->getJson('/api/v1/products')->assertForbidden();
    }
}
