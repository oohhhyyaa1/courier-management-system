<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 32)->unique();
            $table->string('sender_name');
            $table->string('receiver_name');
            $table->foreignId('origin_branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('destination_branch_id')->constrained('branches')->restrictOnDelete();
            $table->enum('status', [
                'pending',
                'in_transit',
                'out_for_delivery',
                'delivered',
                'returned',
            ])->default('pending');
            $table->decimal('weight', 8, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['origin_branch_id', 'created_at']);
            $table->index(['destination_branch_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
