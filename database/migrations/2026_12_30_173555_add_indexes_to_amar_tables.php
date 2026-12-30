<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index(['account_type', 'craft', 'area'], 'users_directory_idx');
        });

        Schema::table('repair_requests', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'requests_owner_idx');
            $table->index('artisan_id', 'requests_artisan_idx');
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'listings_owner_idx');
            $table->index(['status', 'created_at'], 'listings_public_idx');
        });

        Schema::table('market_enquiries', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'enquiries_user_idx');
            $table->index(['seller_id', 'created_at'], 'enquiries_seller_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_directory_idx');
        });

        Schema::table('repair_requests', function (Blueprint $table) {
            $table->dropIndex('requests_owner_idx');
            $table->dropIndex('requests_artisan_idx');
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->dropIndex('listings_owner_idx');
            $table->dropIndex('listings_public_idx');
        });

        Schema::table('market_enquiries', function (Blueprint $table) {
            $table->dropIndex('enquiries_user_idx');
            $table->dropIndex('enquiries_seller_idx');
        });
    }
};
