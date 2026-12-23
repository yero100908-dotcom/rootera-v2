<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'diagnostic_ref')) {
                $table->string('diagnostic_ref', 40)->nullable()->unique()->after('source');
            }
            if (!Schema::hasColumn('contacts', 'utm_source')) {
                $table->string('utm_source', 100)->nullable()->after('diagnostic_ref');
            }
            if (!Schema::hasColumn('contacts', 'utm_medium')) {
                $table->string('utm_medium', 100)->nullable()->after('utm_source');
            }
            if (!Schema::hasColumn('contacts', 'utm_campaign')) {
                $table->string('utm_campaign', 150)->nullable()->after('utm_medium');
            }
            if (!Schema::hasColumn('contacts', 'utm_term')) {
                $table->string('utm_term', 150)->nullable()->after('utm_campaign');
            }
            if (!Schema::hasColumn('contacts', 'gclid')) {
                $table->string('gclid', 150)->nullable()->after('utm_term');
            }
            if (!Schema::hasColumn('contacts', 'landing_page')) {
                $table->string('landing_page', 255)->nullable()->after('gclid');
            }
            if (!Schema::hasColumn('contacts', 'attribution_meta')) {
                $table->json('attribution_meta')->nullable()->after('landing_page');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $columns = [
                'attribution_meta',
                'landing_page',
                'gclid',
                'utm_term',
                'utm_campaign',
                'utm_medium',
                'utm_source',
                'diagnostic_ref',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('contacts', $col)) {
                    if ($col === 'diagnostic_ref') {
                        $table->dropUnique(['diagnostic_ref']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
};
