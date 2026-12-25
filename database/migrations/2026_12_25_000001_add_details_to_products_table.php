<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'category')) {
                $table->string('category', 80)->nullable()->after('product_name');
            }
            if (!Schema::hasColumn('products', 'material')) {
                $table->string('material', 120)->nullable()->after('category');
            }
            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('material');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['category', 'material', 'description'],
                fn (string $col) => Schema::hasColumn('products', $col)
            ));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
