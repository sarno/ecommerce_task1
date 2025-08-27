<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_product_can_be_created()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $response = $this->post('/products', [
            'name' => 'Test Product',
            'price' => 1000,
            'category_id' => Category::factory()->create()->id,
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', ['name' => 'Test Product']);
    }

    public function test_products_can_be_listed()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Product::factory()->count(3)->create();

        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee(Product::first()->name);
    }
}
