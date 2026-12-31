<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A fresh database has no settings row (id = 1), so every page renders an empty
 * site name/title and no logo. Create the row (and settings_conts id = 1) with
 * the Coraxis branding if missing; fill blank name fields if the row exists.
 */
class SeedDefaultSiteSettings extends Migration
{
    public function up()
    {
        if (Schema::hasTable('settings')) {
            $defaults = [
                'site_name'  => 'Coraxis',
                'site_title' => 'Coraxis',
                'description' => 'Coraxis - banking made simple.',
                'currency'   => '$',
                'scurrency'  => 'USD',
                'logo'       => 'photos/default-branding-logo.png',
                'favicon'    => 'photos/default-branding-favicon.png',
                'site_address' => 'https://coraxis.online',
            ];
            if (Schema::hasColumn('settings', 'website_theme')) {
                $defaults['website_theme'] = 'blue.css';
            }

            $row = DB::table('settings')->where('id', 1)->first();
            if (! $row) {
                DB::table('settings')->insert(array_merge(['id' => 1, 'created_at' => now(), 'updated_at' => now()], $defaults));
            } else {
                $fill = [];
                foreach ($defaults as $k => $v) {
                    if (empty($row->$k)) {
                        $fill[$k] = $v;
                    }
                }
                if ($fill) {
                    DB::table('settings')->where('id', 1)->update($fill);
                }
            }
        }

        if (Schema::hasTable('settings_conts') && ! DB::table('settings_conts')->where('id', 1)->exists()) {
            DB::table('settings_conts')->insert(['id' => 1, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down()
    {
        // Non-destructive.
    }
}
