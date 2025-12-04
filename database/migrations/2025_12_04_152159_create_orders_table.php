<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $t->date('order_date');
            $t->decimal('total_amount', 14, 2)->default(0);
            $t->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('orders'); }
};