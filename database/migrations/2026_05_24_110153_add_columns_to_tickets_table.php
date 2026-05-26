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
    Schema::table('tickets', function (Blueprint $table) {
        $table->string('subject')->after('user_id');
        $table->string('category')->after('subject');
        $table->text('description')->after('category');
        $table->string('status')->default('Open')->after('description');
    });
}

public function down(): void
{
    Schema::table('tickets', function (Blueprint $table) {
        $table->dropColumn(['subject', 'category', 'description', 'status']);
    });
}
};
