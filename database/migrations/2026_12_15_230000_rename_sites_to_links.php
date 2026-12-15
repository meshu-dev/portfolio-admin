<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::rename('sites', 'links');
        Schema::rename('type_sites', 'type_links');

        Schema::table('type_links', function (Blueprint $table) {
            $table->renameColumn('site_id', 'link_id');
        });
    }

    public function down(): void
    {
        Schema::table('type_links', function (Blueprint $table) {
            $table->renameColumn('link_id', 'site_id');
        });

        Schema::rename('type_links', 'type_sites');
        Schema::rename('links', 'sites');
    }
};
