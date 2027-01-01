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

/*
|--------------------------------------------------------------------------
| Plugin Default Permission Settings
|--------------------------------------------------------------------------
*/

use App\Enums\MemberRole;

return [
    // Keys mirror the nav tree in config/admin/navigation.php so the
    // resolver (PermissionRegistry::getDefaultFromNestedArray) can walk them:
    // top key `seo` with a `children` map. Flat dotted keys never match the
    // walker and silently fall back to ADMIN/ADMIN.
    //
    // The top key is also what core's route check reads: EnsurePluginAdminAccess
    // takes the route name after `admin.` (dixlase-seo::admin.seo.sitemap.update
    // -> seo.sitemap.update) and uses the longest prefix declared here. It used
    // to be `dixlase-seo`, which no route path starts with, so every SEO route
    // fell back to ADMIN/ADMIN and role overrides reached only the sidebar.
    'permissions' => [
        'seo' => [
            'children' => [
                // Basic settings (administrator only)
                'base' => [
                    'access_roles' => MemberRole::ADMIN->value,
                    'view_roles' => MemberRole::ADMIN->value,
                ],
                // Sitemap and robots.txt settings (administrator only)
                'sitemap' => [
                    'access_roles' => MemberRole::ADMIN->value,
                    'view_roles' => MemberRole::ADMIN->value,
                ],
                // External service integration (site-verification token +
                // analytics ID are emitted into public HTML). Admins may VIEW
                // the settings, but only SUPER_ADMIN may EDIT them, so a
                // delegated admin cannot hijack Search Console verification or
                // repoint analytics.
                'external' => [
                    'access_roles' => MemberRole::SUPER_ADMIN->value,
                    'view_roles' => MemberRole::ADMIN->value,
                ],
                // Plugin integration settings (administrator only)
                'integrations' => [
                    'access_roles' => MemberRole::ADMIN->value,
                    'view_roles' => MemberRole::ADMIN->value,
                ],
            ],
        ],
    ],
];
