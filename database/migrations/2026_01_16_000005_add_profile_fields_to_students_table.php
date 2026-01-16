<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('nisn')->nullable()->unique()->after('nis');
            $table->text('address')->nullable()->after('date_of_birth');
            $table->string('parent_name')->nullable()->after('address');
            $table->string('parent_relation')->nullable()->after('parent_name');
            $table->string('parent_phone')->nullable()->after('parent_relation');
            $table->text('parent_address')->nullable()->after('parent_phone');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'nisn',
                'address',
                'parent_name',
                'parent_relation',
                'parent_phone',
                'parent_address',
            ]);
        });
    }
};
