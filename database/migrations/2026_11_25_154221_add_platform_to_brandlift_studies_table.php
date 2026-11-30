<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Existing studies were all trafficked to CM360, so they default to it.
     */
    public function up(): void
    {
        Schema::table('brandlift_studies', function (Blueprint $table) {
            $table->string('platform', 20)->default('cm360')->after('market')->index();
        });
    }

    public function down(): void
    {
        Schema::table('brandlift_studies', function (Blueprint $table) {
            $table->dropIndex(['platform']);
            $table->dropColumn('platform');
        });
    }
};
