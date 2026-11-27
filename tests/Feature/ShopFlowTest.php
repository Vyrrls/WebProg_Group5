<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    private function member(): User
    {
        return User::create(['username' => 'bob', 'name' => 'Bob', 'email' => 'bob@x.com',
            'password' => 'password1', 'address' => 'Somewhere', 'role' => 'member']);
    }

    private function product(int $stock = 5): Product
    {
        $cat = Category::create(['name' => 'Toys']);

        return Product::create(['category_id' => $cat->id, 'name' => 'Ball', 'description' => 'Round',
            'price' => 1000, 'stock' => $stock]);
    }

    public function test_login_by_username_or_email_and_wrong_password(): void
    {
        $this->member();

        $this->post('/login', ['login' => 'bob', 'password' => 'password1'])->assertRedirect('/');
        $this->post('/logout');
        $this->post('/login', ['login' => 'bob@x.com', 'password' => 'password1'])->assertRedirect('/');
        $this->post('/logout');
        $this->post('/login', ['login' => 'bob', 'password' => 'nope'])->assertSessionHasErrors('login');
    }

    public function test_register_rules(): void
    {
        $this->member();

        $this->post('/register', ['username' => 'a', 'name' => 'A', 'email' => 'bob@x.com',
            'password' => 'short', 'address' => ''])
            ->assertSessionHasErrors(['email', 'password', 'address']);

        $this->post('/register', ['username' => 'a', 'name' => 'A', 'email' => 'a@x.com',
            'password' => 'longenough', 'address' => 'Here'])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_cart_validates_stock_and_checkout_reduces_it(): void
    {
        $user = $this->member();
        $product = $this->product(stock: 5);

        $this->actingAs($user)->post('/cart', ['product_id' => $product->id, 'quantity' => 6])
            ->assertSessionHasErrors('quantity');
        $this->post('/cart', ['product_id' => $product->id, 'quantity' => 0])->assertSessionHasErrors('quantity');

        $this->post('/cart', ['product_id' => $product->id, 'quantity' => ''])->assertRedirect('/cart'); // blank = 1
        $this->post('/cart', ['product_id' => $product->id, 'quantity' => 4])->assertRedirect('/cart');
        $this->post('/cart', ['product_id' => $product->id, 'quantity' => 1])->assertSessionHasErrors('quantity'); // 5 + 1 > stock

        $this->post('/checkout', ['address' => 'New address'])->assertRedirect();
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(0, $user->cartItems()->count());
        $this->assertSame(5000, $user->transactions()->first()->total);
    }

    public function test_every_page_renders_for_its_role(): void
    {
        $product = $this->product();
        $member = $this->member();
        $admin = User::create(['username' => 'adm', 'name' => 'Adm', 'email' => 'adm@x.com',
            'password' => 'password1', 'address' => 'HQ', 'role' => 'admin']);

        foreach (['/', '/search?q=ball', '/login', '/register', "/products/{$product->id}"] as $url) {
            $this->get($url)->assertOk();
        }
        $this->actingAs($member)->post('/cart', ['product_id' => $product->id, 'quantity' => 1]);
        foreach (['/cart', '/checkout', '/history', '/profile', "/products/{$product->id}"] as $url) {
            $this->actingAs($member)->get($url)->assertOk();
        }
        foreach (['/manage/products', '/manage/products/create', "/manage/products/{$product->id}/edit",
            '/manage/categories', '/profile'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_search_requires_a_query(): void
    {
        $this->get('/search?q=')->assertSessionHasErrors('q');
    }

    public function test_roles_are_enforced(): void
    {
        $this->get('/cart')->assertRedirect('/login');
        $this->actingAs($this->member())->get('/manage/products')->assertForbidden();
    }
}
