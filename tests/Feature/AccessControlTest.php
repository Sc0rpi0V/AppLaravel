<?php

namespace Tests\Feature;

use App\Models\PaiementInfo;
use App\Models\SiteInfo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_are_reserved_to_admins(): void
    {
        $client = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->actingAs($client)->get('/admin/dashboard')->assertRedirect('/');
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_role_cannot_be_mass_assigned_on_profile_update(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/profile', [
            'name' => 'Test',
            'firstname' => 'User',
            'email' => $user->email,
            'role' => 'admin',
        ]);

        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_site_and_bank_endpoints_require_authentication(): void
    {
        $this->getJson('/get-site-info')->assertUnauthorized();
        $this->getJson('/get-paiement-info')->assertUnauthorized();
        $this->deleteJson('/delete-site-info', ['siteName' => 'x'])->assertUnauthorized();
    }

    public function test_users_only_see_and_delete_their_own_records(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        SiteInfo::create([
            'user_id' => $alice->id,
            'siteName' => 'Site Alice',
            'siteDescription' => 'd',
            'siteUrlName' => 'https://alice.example',
            'siteListPlugins' => 'yoast',
            'siteType' => 'vitrine',
            'siteTheme' => 'astra',
            'siteEditor' => 'gutenberg',
        ]);
        PaiementInfo::create([
            'user_id' => $alice->id,
            'iban' => 'FR7630006000011234567890189',
            'bic' => 'AGRIFRPP',
            'bankName' => 'Banque',
            'addressBank' => 'Paris',
        ]);

        $this->actingAs($bob)->getJson('/get-site-info')->assertJsonPath('siteInfo', null);
        $this->actingAs($bob)->getJson('/get-paiement-info')->assertJsonPath('paiementInfo', null);

        $this->actingAs($bob)->deleteJson('/delete-site-info', ['siteName' => 'Site Alice']);
        $this->actingAs($bob)->deleteJson('/delete-paiement-info', ['iban' => 'FR7630006000011234567890189']);

        $this->assertDatabaseCount('site_infos', 1);
        $this->assertDatabaseCount('paiement_infos', 1);

        $this->actingAs($alice)->getJson('/get-site-info')->assertJsonPath('siteInfo.siteName', 'Site Alice');
    }
}
