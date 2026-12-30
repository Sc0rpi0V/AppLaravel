<?php

namespace Tests\Feature;

use App\Models\Formations;
use App\Models\Paiement;
use App\Models\User;
use Database\Seeders\FormationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormationPurchaseTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(FormationSeeder::class);
        $this->user = User::factory()->create();
    }

    private function checkoutData(): array
    {
        return [
            'name' => 'Martin',
            'firstname' => 'Camille',
            'email' => 'camille@example.com',
            'address' => '12 rue des Lilas',
            'city' => 'Toulouse',
            'postal_code' => '31000',
            'phone' => '0600000000',
        ];
    }

    public function test_catalogue_lists_formations_from_database_and_filters_by_category(): void
    {
        $this->get('/services/formation')
            ->assertOk()
            ->assertSee('Formation de Base sur WordPress')
            ->assertSee('Formation SEO pour WordPress');

        $this->get('/services/formation?category=seo')
            ->assertOk()
            ->assertSee('Formation SEO pour WordPress')
            ->assertDontSee('Formation de Base sur WordPress');
    }

    public function test_guest_cannot_use_the_cart(): void
    {
        $formation = Formations::first();

        $this->post('/cart/add', ['formation_id' => $formation->id])->assertRedirect('/login');
        $this->assertNull(session('cart'));
    }

    public function test_cart_price_comes_from_database_not_from_the_form(): void
    {
        $formation = Formations::where('slug', 'seo-wordpress')->first();

        $this->actingAs($this->user)
            ->post('/cart/add', ['formation_id' => $formation->id, 'price' => 1])
            ->assertRedirect('/services/formation');

        $this->assertSame(229, session('cart')[$formation->id]['price']);
    }

    public function test_full_purchase_unlocks_formations_without_storing_card_secrets(): void
    {
        $formation = Formations::where('slug', 'gutenberg-wordpress')->first();

        $this->actingAs($this->user)->post('/cart/add', ['formation_id' => $formation->id]);
        $this->post('/checkout/submit', $this->checkoutData())->assertRedirect('/paiement');

        $this->post('/paiement/submit', [
            'payment_method' => 'card',
            'card_number' => '4242424242424242',
            'card_holder' => 'Camille Martin',
            'expiry_date' => '12/29',
            'cvc' => '123',
        ])->assertRedirect('/checkout/complete');

        $this->assertTrue($this->user->formations()->whereKey($formation->id)->exists());
        $this->assertNull(session('cart'));

        $paiement = Paiement::sole();
        $this->assertSame('4242', $paiement->card_last4);
        $this->assertSame(149, $paiement->amount);
        $this->assertSame($this->user->id, $paiement->user_id);
        $this->assertDatabaseMissing('paiements', ['card_last4' => '4242424242424242']);

        $this->get('/formations')->assertOk()->assertSee($formation->title);
    }

    public function test_already_owned_formation_cannot_be_added_again(): void
    {
        $formation = Formations::first();
        $this->user->formations()->attach($formation);

        $this->actingAs($this->user)
            ->post('/cart/add', ['formation_id' => $formation->id])
            ->assertSessionHas('error');

        $this->assertEmpty(session('cart', []));
    }

    public function test_payment_page_requires_a_checkout_step(): void
    {
        $this->actingAs($this->user)->get('/paiement')->assertRedirect('/cart');
    }
}
