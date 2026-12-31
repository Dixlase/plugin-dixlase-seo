<?php

/**
 * This file is part of Dixlase SEO.
 *
 * Copyright (C) 2026 exc-D inc. and Dixlase contributors
 * https://exc-d.com
 *
 * Dixlase SEO is dual-licensed. You may use this file under either:
 *
 *   (a) the GNU General Public License version 3, as published
 *       by the Free Software Foundation; or
 *
 *   (b) a commercial license agreement obtained from exc-D inc.
 *
 * Unless you have entered into a commercial license agreement, this
 * file is governed by the GPL terms below.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, version 3 of the License.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

use App\Services\PermissionRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Move this plugin's saved role overrides from the old permission keys to the
 * new ones.
 *
 * The keys in config/admin/roles.php used to start with `dixlase-seo`, which no
 * route path starts with, so core's route check never found them. They now
 * start with `seo`, the path every SEO admin route carries
 * (dixlase-seo::admin.seo.<screen>). Overrides an operator saved under the old
 * keys still reflect a real decision, so they follow the keys rather than
 * being left behind.
 *
 * Only this plugin's rows are touched: source_type `plugin` with source_id
 * `DixlaseSEO`. Where a site already has a row under the new key, that row wins
 * and the old one is dropped.
 */
return new class extends Migration
{
    private const SOURCE_ID = 'DixlaseSEO';

    public function up(): void
    {
        $this->move('dixlase-seo', 'seo');
    }

    public function down(): void
    {
        $this->move('seo', 'dixlase-seo');
    }

    private function move(string $from, string $to): void
    {
        if (! Schema::hasTable('role_permission_overrides')) {
            return;
        }

        $rows = DB::table('role_permission_overrides')
            ->where('source_type', 'plugin')
            ->where('source_id', self::SOURCE_ID)
            ->where(function ($query) use ($from) {
                $query->where('menu_key', $from)
                    ->orWhere('menu_key', 'like', $from.'.%');
            })
            ->get(['id', 'site_id', 'menu_key']);

        foreach ($rows as $row) {
            $newKey = $to.substr($row->menu_key, strlen($from));

            $taken = DB::table('role_permission_overrides')
                ->where('site_id', $row->site_id)
                ->where('source_type', 'plugin')
                ->where('source_id', self::SOURCE_ID)
                ->where('menu_key', $newKey)
                ->exists();

            if ($taken) {
                DB::table('role_permission_overrides')->where('id', $row->id)->delete();

                continue;
            }

            DB::table('role_permission_overrides')
                ->where('id', $row->id)
                ->update(['menu_key' => $newKey]);
        }

        if ($rows->isNotEmpty() && class_exists(PermissionRegistry::class)) {
            PermissionRegistry::clearCache();
        }
    }
};
