<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * - Ne stocke plus jamais le numéro de carte complet ni le CVC (seulement les 4 derniers chiffres).
     * - Rattache paiements, commandes et infos de site à leur utilisateur.
     * - Les messages de contact peuvent venir d'un visiteur non connecté.
     * - Date de dernière connexion pour les statistiques admin.
     * - Complément d'adresse facultatif sur les commandes.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_login_at')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('address2')->nullable()->change();
        });

        Schema::table('paiements', function (Blueprint $table) {
            $table->dropColumn(['card_number', 'cvc']);
        });

        Schema::table('paiements', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payment_method', 10)->nullable();
            $table->string('card_last4', 4)->nullable();
            $table->unsignedInteger('amount')->default(0);
        });

        Schema::table('site_infos', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('site_infos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('paiements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('order_id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['payment_method', 'card_last4', 'amount']);
            $table->string('card_number')->nullable();
            $table->string('cvc')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('last_login_at');
        });
    }
};
