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
        Schema::create('parser_settings', function (Blueprint $table) {
            $table->id();
            $table->string('yandex_url');
            $table->string('organization_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_parsed_at')->nullable();
            $table->integer('total_reviews_count')->default(0);
            $table->decimal('average_rating', 3, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parser_settings');
    }
};
