<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_filter_update_and_soft_delete_products(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Desk Lamp',
            'category_id' => $category->id,
            'description' => 'Warm light',
            'price' => '29.90',
            'stock' => 12,
            'enabled' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();
        $this->assertSame($category->name, $product->category->name);

        $this->get(route('admin.products.index', ['status' => 'enabled']))->assertOk()->assertSee('Desk Lamp');
        $this->put(route('admin.products.update', $product), [
            'name' => 'Desk Lamp Pro',
            'category_id' => $category->id,
            'description' => 'Warm dimmable light',
            'price' => '39.90',
            'stock' => 8,
            'enabled' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $this->delete(route('admin.products.destroy', $product))->assertRedirect();
        $this->assertSoftDeleted($product);
    }

    public function test_non_admin_cannot_access_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_admin_can_bulk_soft_delete_products(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $products = Product::factory()->count(2)->create();

        $this->post(route('admin.products.bulk-destroy'), ['ids' => $products->modelKeys()])->assertRedirect();
        $this->assertSame(0, Product::count());
        $this->assertSame(2, Product::withTrashed()->count());
    }
}
