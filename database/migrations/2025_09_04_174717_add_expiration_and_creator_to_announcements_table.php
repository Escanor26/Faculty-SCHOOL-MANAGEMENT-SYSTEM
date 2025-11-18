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
    Schema::table('announcements', function (Blueprint $table) {
        $table->foreignId('created_by')->after('id')->constrained('users')->onDelete('cascade');
        $table->timestamp('expiration_date')->nullable()->after('content');
    });
}

public function down(): void
{
    Schema::table('announcements', function (Blueprint $table) {
        $table->dropColumn('expiration_date');
        $table->dropForeign(['created_by']);
        $table->dropColumn('created_by');
    });
}

};
