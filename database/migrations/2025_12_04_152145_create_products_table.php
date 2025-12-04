<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->decimal('price', 12, 2);
            $t->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('products'); }
};
