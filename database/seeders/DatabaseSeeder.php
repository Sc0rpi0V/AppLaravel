<?php

namespace Database\Seeders;

use App\Models\Formations;
use App\Models\Message;
use App\Models\NewsletterSubmission;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Données de démonstration : `php artisan migrate:fresh --seed`.
 *
 * Comptes créés (mot de passe : "password") :
 *  - admin@example.com  → back-office /admin/dashboard
 *  - client@example.com → espace client avec deux formations achetées
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(FormationSeeder::class);

        User::factory()->create([
            'name' => 'Admin',
            'firstname' => 'Démo',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $client = User::factory()->create([
            'name' => 'Martin',
            'firstname' => 'Camille',
            'email' => 'client@example.com',
            'password' => Hash::make('password'),
            'gender' => 'Mme',
            'address' => '12 rue des Lilas',
            'city' => 'Toulouse',
            'postalcode' => '31000',
            'country' => 'France',
            'phone' => '0600000000',
            'last_login_at' => now()->subHours(3),
        ]);

        $client->formations()->attach(
            Formations::whereIn('slug', ['bases-wordpress', 'gutenberg-wordpress'])->pluck('id')
        );

        User::factory(8)->create()->each(function (User $user) {
            $user->formations()->attach(Formations::inRandomOrder()->limit(rand(0, 3))->pluck('id'));
        });

        NewsletterSubmission::create(['email' => $client->email, 'submitted_at' => now()->subDays(12)]);

        Message::create([
            'user_id' => $client->id,
            'name' => 'Camille Martin',
            'email' => $client->email,
            'message' => 'Bonjour, proposez-vous la formation Gutenberg en intra-entreprise ?',
        ]);

        Message::create([
            'name' => 'Visiteur',
            'email' => 'visiteur@example.com',
            'message' => 'Je souhaite un devis pour la refonte de mon site vitrine.',
        ]);

        foreach (['/', 'services', 'services/formation', 'blog', 'project', 'contact', 'about'] as $i => $page) {
            for ($n = 0; $n < 12 - $i; $n++) {
                Visit::create(['ip_address' => '192.0.2.'.rand(1, 60), 'page' => $page, 'visited_at' => now()->subDays(rand(0, 20))]);
            }
        }
    }
}
