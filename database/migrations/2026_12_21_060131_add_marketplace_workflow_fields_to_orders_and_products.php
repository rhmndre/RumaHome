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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('voucher_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->decimal('discount_total', 15, 2)->default(0)->after('total');
            $table->string('cancellation_status', 20)->default('none')->index();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancellation_requested_at')->nullable();
            $table->text('cancellation_review_note')->nullable();
            $table->foreignId('cancellation_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancellation_reviewed_at')->nullable();
            $table->string('refund_reference', 150)->nullable();
            $table->timestamp('refunded_at')->nullable();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('moderation_status', 20)->default('approved')->index();
            $table->text('moderation_note')->nullable();
            $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('moderated_at')->nullable();
            $table->boolean('is_featured')->default(false)->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('moderated_by');
            $table->dropColumn([
                'moderation_status',
                'moderation_note',
                'moderated_at',
                'is_featured',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cancellation_reviewed_by');
            $table->dropConstrainedForeignId('voucher_id');
            $table->dropColumn([
                'discount_total',
                'cancellation_status',
                'cancellation_reason',
                'cancellation_requested_at',
                'cancellation_review_note',
                'cancellation_reviewed_at',
                'refund_reference',
                'refunded_at',
            ]);
        });
    }
};
