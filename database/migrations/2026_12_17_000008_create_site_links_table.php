<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_links', function (Blueprint $table) {
            $table->id();
            $table->string('group_name', 100)->default('sistem-informasi');
            $table->string('label');
            $table->string('url', 2048);
            $table->string('icon')->nullable();
            $table->boolean('is_external')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['group_name', 'is_active', 'sort_order'], 'site_links_group_active_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_links');
    }
};
