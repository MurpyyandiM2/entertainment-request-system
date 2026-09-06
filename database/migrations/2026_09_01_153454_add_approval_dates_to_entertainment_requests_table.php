<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entertainment_requests', function (Blueprint $table) {
            $table->dateTime('acknowledged_at')->nullable()->after('status');
            $table->dateTime('approved_at')->nullable()->after('acknowledged_at');
            $table->dateTime('authorized_at')->nullable()->after('approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('entertainment_requests', function (Blueprint $table) {
            $table->dropColumn(['acknowledged_at', 'approved_at', 'authorized_at']);
        });
    }
};