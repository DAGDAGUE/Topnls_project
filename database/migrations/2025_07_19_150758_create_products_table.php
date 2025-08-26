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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('image')->nullable();
            $table->text('images')->nullable();
            $table->string('reference');
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('quantity')->default(10);
            $table->text('specifications')->nullable();
            $table->string('specifications_file')->nullable();
            $table->text('features_images')->nullable();
            $table->string('datasheet_file')->nullable();
            $table->string('manual_file')->nullable();
            $table->string('certificates_file')->nullable();
            $table->string('images_zip_file')->nullable();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
