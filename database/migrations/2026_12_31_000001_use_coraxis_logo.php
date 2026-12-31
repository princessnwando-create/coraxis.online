<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Switch the site from the old Citizen United branding images to the Coraxis
 * logo/favicon. Only replaces the old defaults, never a logo uploaded in admin.
 */
class UseCoraxisLogo extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $row = DB::table('settings')->where('id', 1)->first();
        if (! $row) {
            return;
        }
        $updates = [];
        if (empty($row->logo) || $row->logo === 'photos/default-branding-logo.png') {
            $updates['logo'] = 'photos/coraxis-logo.png';
        }
        if (empty($row->favicon) || $row->favicon === 'photos/default-branding-favicon.png') {
            $updates['favicon'] = 'photos/coraxis-favicon.png';
        }
        if ($updates) {
            DB::table('settings')->where('id', 1)->update($updates);
        }
    }

    public function down()
    {
        // Non-destructive.
    }
}
