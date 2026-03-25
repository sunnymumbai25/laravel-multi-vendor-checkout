namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;

class CheckoutTest extends TestCase
{
    public function test_user_can_add_to_cart()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->post(route('cart.add'), [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('success', 'Product added to cart.');
    }

    public function test_user_can_checkout()
    {
        $user = User::factory()->create();
        $cart = Cart::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('cart.processCheckout'), [
                'name' => 'John Doe',
                'contact' => '1234567890',
                'address' => '123 Main St',
            ])
            ->assertRedirect(route('payment.page'))
            ->assertSessionHas('success', 'Orders created successfully. Proceed to payment.');
    }
}
