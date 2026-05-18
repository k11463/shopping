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
        Schema::rename('product_comments', 'order_comments');
        Schema::rename('product_comment_images', 'order_comment_images');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('order_comments', 'product_comments');
        Schema::rename('order_comment_images', 'product_comment_images');
    }
};
