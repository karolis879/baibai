<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->string('listing_type')->default('fixed')->after('user_id');
            $table->string('status')->default('active')->after('listing_type');

            $table->decimal('starting_price', 10, 2)->nullable()->after('price');
            $table->decimal('min_bid_increment', 10, 2)->default(1.00)->after('starting_price');
            $table->decimal('buy_now_price', 10, 2)->nullable()->after('min_bid_increment');
            $table->decimal('reserve_price', 10, 2)->nullable()->after('buy_now_price');
            $table->timestamp('auction_ends_at')->nullable()->after('reserve_price');
            $table->foreignId('winner_id')->nullable()->after('auction_ends_at')->constrained('users')->nullOnDelete();

            $table->index(['listing_type', 'status']);
            $table->index('auction_ends_at');
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('winner_id');
            $table->dropIndex(['listing_type', 'status']);
            $table->dropIndex(['auction_ends_at']);

            $table->dropColumn([
                'listing_type',
                'status',
                'starting_price',
                'min_bid_increment',
                'buy_now_price',
                'reserve_price',
                'auction_ends_at',
            ]);
        });
    }
};
