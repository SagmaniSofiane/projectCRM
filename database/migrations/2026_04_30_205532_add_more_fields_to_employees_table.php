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
    Schema::table('employees', function (Blueprint $table) {
        if (!Schema::hasColumn('employees', 'first_name')) {
            $table->string('first_name')->nullable();
        }
        if (!Schema::hasColumn('employees', 'last_name')) {
            $table->string('last_name')->nullable();
        }
        if (!Schema::hasColumn('employees', 'full_name')) {
            $table->string('full_name')->nullable();
        }
        if (!Schema::hasColumn('employees', 'email')) {
            $table->string('email')->unique()->nullable();
        }
        if (!Schema::hasColumn('employees', 'age')) {
            $table->integer('age')->nullable();
        }
        if (!Schema::hasColumn('employees', 'phone')) {
            $table->string('phone')->nullable();
        }
        if (!Schema::hasColumn('employees', 'address')) {
            $table->string('address')->nullable();
        }
        if (!Schema::hasColumn('employees', 'cin')) {
            $table->string('cin')->unique()->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->dropColumn([
            'first_name',
            'last_name',
            'full_name',
            'email',
            'age',
            'phone',
            'address',
            'cin',
        ]);
    });
}



};
