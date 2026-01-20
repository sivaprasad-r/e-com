<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'user']);
    }

    public function test_admin_can_create_product()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100,
            'stock' => 10,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Test Product']);
    }

    public function test_user_can_place_order()
    {
        Mail::fake();

        $user = User::factory()->create();
        $user->assignRole('user');

        $product = Product::create([
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100,
            'stock' => 10,
        ]);

        // Add to cart
        $response = $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect(route('cart.index'));
        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 2]);

        // Place order
        $response = $this->actingAs($user)->post(route('orders.store'));

        $response->assertRedirect(route('orders.index'));
        
        // Verify Order
        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'total_price' => 200]);
        $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'quantity' => 2]);
        
        // Verify Stock Reduced
        $this->assertEquals(8, $product->fresh()->stock);

        // Verify Cart Empty
        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);

        // Verify Email Sent
        Mail::assertQueued(\App\Mail\OrderPlaced::class);
    }

    public function test_guest_can_view_products()
    {
        $product = Product::create([
            'name' => 'Guest Product',
            'description' => 'For guests',
            'price' => 50,
            'stock' => 10,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Guest Product');
        $response->assertSee('Login to Buy');
    }

    public function test_user_dashboard_has_links()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Start Shopping');
        $response->assertSee('My Orders');
        $response->assertSee(route('products.index'));
        $response->assertSee(route('orders.index'));
    }

    public function test_user_redirected_to_shop_after_login()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('products.index'));
    }

    public function test_admin_redirected_to_dashboard_after_login()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_app_name_is_updated()
    {
        $response = $this->get('/');
        $response->assertSee(config('app.name'));
    }

    public function test_search_works_without_filters()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        Product::create(['name' => 'Searchable Product', 'price' => 100, 'stock' => 10]);
        Product::create(['name' => 'Other Product', 'price' => 200, 'stock' => 10]);

        $response = $this->actingAs($user)->get('/products?search=Searchable');

        $response->assertStatus(200);
        $response->assertSee('Searchable Product');
        $response->assertDontSee('Other Product');
    }

    public function test_search_validation()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get('/products?min_price=-10');
        $response->assertSessionHasErrors('min_price');
    }

    public function test_admin_cannot_access_user_pages()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('products.index'));
        $response->assertStatus(403);
    }

    public function test_user_can_access_products_page()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get(route('products.index'));
        $response->assertStatus(200);
    }

    public function test_seeded_user_has_correct_role()
    {
        $this->seed();
        $user = User::where('email', 'user@example.com')->first();
        $this->assertTrue($user->hasRole('user'));
    }

    public function test_newly_registered_user_has_role()
    {
        $this->seed(); // Ensure roles exist
        
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'newuser@example.com')->first();
        $this->assertTrue($user->hasRole('user'));
        $response->assertRedirect(route('products.index'));
    }

    public function test_order_confirmation_email_is_sent()
    {
        \Illuminate\Support\Facades\Mail::fake();

        $user = User::factory()->create();
        $user->assignRole('user');
        $product = Product::create([
            'name' => 'Test Product',
            'description' => 'Test Description',
            'stock' => 10, 
            'price' => 100
        ]);

        $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('orders.store'));

        \Illuminate\Support\Facades\Mail::assertQueued(\App\Mail\OrderPlaced::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }

    public function test_api_login_and_access()
    {
        $user = User::factory()->create([
            'email' => 'apiuser@example.com',
            'password' => bcrypt('password'),
        ]);

        // Test Login
        $response = $this->postJson('/api/login', [
            'email' => 'apiuser@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['token', 'user']);

        $token = $response->json('token');

        // Test Protected Route
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/user');

        $response->assertStatus(200)
                 ->assertJson(['email' => 'apiuser@example.com']);
                 
        // Test Logout
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/logout');
        
        $response->assertStatus(200);
    }

    public function test_full_api_flow()
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        $product = Product::create([
            'name' => 'API Product',
            'description' => 'API Desc',
            'stock' => 10, 
            'price' => 50
        ]);

        // Login
        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $token = $response->json('token');

        // Get Products
        $response = $this->getJson('/api/products');
        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'API Product']);

        // Add to Cart
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
                         ->postJson('/api/cart', [
                             'product_id' => $product->id,
                             'quantity' => 2,
                         ]);
        $response->assertStatus(200)
                 ->assertJson(['message' => 'Product added to cart.']);

        // Place Order
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
                         ->postJson('/api/orders');
        $response->assertStatus(200)
                 ->assertJson(['message' => 'Order placed successfully.']);
        
        // Verify Order
        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'total_price' => 100]);
    }
}
