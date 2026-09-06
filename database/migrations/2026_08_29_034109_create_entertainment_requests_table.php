<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('entertainment_requests', function (Blueprint $table) {
        $table->id();
        $table->string('request_no')->unique();
        $table->date('request_date');
        $table->string('company');
        $table->string('guest_name');
        $table->integer('no_person');
        $table->string('department');
        $table->string('entertainer')->nullable();
        $table->time('time')->nullable();
        $table->date('date');
        $table->string('place');
        $table->text('items_order')->nullable();          // <-- DIPERBAIKI
        $table->text('purpose');
        $table->decimal('expected_revenue', 15, 2)->nullable()->default(0);    // <-- DIPERBAIKI
        $table->decimal('ytd_revenue', 15, 2)->nullable()->default(0);         // <-- DIPERBAIKI
        $table->decimal('last_year_revenue', 15, 2)->nullable()->default(0);   // <-- DIPERBAIKI
        $table->string('status')->default('Pending');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('entertainment_requests');
    }
};