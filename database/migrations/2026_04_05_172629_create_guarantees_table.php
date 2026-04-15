<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('guarantees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();

            $table->string('type'); // ktp | barang
            $table->string('ktp_number')->nullable();
            $table->string('ktp_name')->nullable();
            $table->string('ktp_image_path')->nullable();

            $table->text('item_description')->nullable();
            $table->string('item_image_path')->nullable();

            $table->boolean('is_returned')->default(false);
            $table->timestamp('returned_at')->nullable();
            $table->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guarantees');
    }
};
