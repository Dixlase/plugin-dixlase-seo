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

namespace Plugins\DixlaseSEO\Tests\Feature\Admin;

use App\Enums\MemberRole;
use App\Enums\MemberStatus;
use App\Http\Middleware\EnsurePluginAdminAccess;
use App\Models\Member;
use App\Models\RolePermissionOverride;
use App\Models\Site;
use App\Services\PermissionRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * Core judges every plugin admin route with EnsurePluginAdminAccess, which
 * takes the route name after `admin.` and uses the longest prefix declared in
 * the plugin's config/admin/roles.php. The SEO routes are named
 * dixlase-seo::admin.seo.<screen>, so roles.php has to declare its tree under
 * `seo`. It used to be `dixlase-seo`, which nothing matched: every route fell
 * back to ADMIN/ADMIN, and a role override reached only the sidebar.
 */
class RoutePermissionKeyTest extends TestCase
{
    use RefreshDatabase;

    private const PLUGIN = 'DixlaseSEO';

    private const ROUTE_PREFIX = 'dixlase-seo::admin.seo.';

    protected function tearDown(): void
    {
        PermissionRegistry::clearCache();

        parent::tearDown();
    }

    /**
     * Every route name in routes/admin.php, read from the file so a new route
     * is covered without editing this test.
     *
     * @return array<string, array{0: string}>
     */
    public static function adminRouteNames(): array
    {
        $source = (string) file_get_contents(dirname(__DIR__, 3).'/routes/admin.php');
        preg_match_all("/->name\\('([^']+)'\\)/", $source, $matches);

        $names = [];
        foreach ($matches[1] as $name) {
            if ($name === self::ROUTE_PREFIX) {
                continue;
            }
            $names[$name] = [self::ROUTE_PREFIX.$name];
        }

        return $names;
    }

    private function requestFor(string $routeName, string $method = 'GET'): Request
    {
        $route = (new Route([$method], 'seo-test', fn () => null))->name($routeName);
        $request = Request::create('/seo-test', $method);
        $request->setRouteResolver(fn () => $route);

        return $request;
    }

    private function resolveMenuKey(string $routeName): string
    {
        $method = new ReflectionMethod(EnsurePluginAdminAccess::class, 'resolveMenuKey');

        return $method->invoke(new EnsurePluginAdminAccess(), $this->requestFor($routeName), self::PLUGIN);
    }

    private function member(MemberRole $role): Member
    {
        return Member::create([
            'account_name' => 'seo-'.strtolower($role->name),
            'display_name' => 'SEO '.$role->name,
            'email' => 'seo-'.strtolower($role->name).'@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => $role,
            'status' => MemberStatus::Active,
        ]);
    }

    public function test_the_route_file_has_routes_to_check(): void
    {
        $this->assertGreaterThanOrEqual(9, count(self::adminRouteNames()));
    }

    #[DataProvider('adminRouteNames')]
    public function test_each_admin_route_resolves_to_a_declared_key(string $routeName): void
    {
        $key = $this->resolveMenuKey($routeName);

        $this->assertTrue(
            PermissionRegistry::hasPluginDefinition(self::PLUGIN, $key),
            "{$routeName} resolves to `{$key}`, which roles.php does not declare, so it would fall back to ADMIN/ADMIN."
        );
    }

    /**
     * An override is saved under the screen's key (`seo.sitemap`), so this is
     * checked on the route that opens the screen. Write routes resolve to the
     * longer `seo.sitemap.update`, which core's lookup also treats as
     * declared; that is core's to fix and is tracked there.
     */
    public function test_a_role_override_reaches_the_screen_route(): void
    {
        $admin = $this->member(MemberRole::ADMIN);

        RolePermissionOverride::create([
            'source_type' => RolePermissionOverride::SOURCE_PLUGIN,
            'source_id' => self::PLUGIN,
            'menu_key' => 'seo.sitemap',
            'access_roles' => MemberRole::SUPER_ADMIN->value,
            'view_roles' => MemberRole::SUPER_ADMIN->value,
            'updated_by' => $admin->id,
        ]);
        PermissionRegistry::clearCache();

        $this->actingAs($admin, 'member');

        try {
            (new EnsurePluginAdminAccess())->handle(
                $this->requestFor(self::ROUTE_PREFIX.'sitemap'),
                fn () => response('passed'),
                self::PLUGIN,
            );
            $this->fail('An ADMIN opened a screen restricted to SUPER_ADMIN.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }
    }

    public function test_the_external_screen_stays_super_admin_only_to_edit(): void
    {
        $this->actingAs($this->member(MemberRole::ADMIN), 'member');

        try {
            (new EnsurePluginAdminAccess())->handle(
                $this->requestFor(self::ROUTE_PREFIX.'external.update', 'PATCH'),
                fn () => response('passed'),
                self::PLUGIN,
            );
            $this->fail('An ADMIN passed the route check for saving the external services settings.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }
    }

    private function runMigration(string $direction = 'up'): void
    {
        $migration = require dirname(__DIR__, 3).'/database/migrations/0001_01_01_000003_move_role_overrides_to_route_keys.php';
        $migration->{$direction}();
    }

    private function override(string $sourceId, string $menuKey, int $siteId = 1): void
    {
        DB::table('role_permission_overrides')->insert([
            'site_id' => $siteId,
            'source_type' => 'plugin',
            'source_id' => $sourceId,
            'menu_key' => $menuKey,
            'access_roles' => MemberRole::SUPER_ADMIN->value,
            'view_roles' => MemberRole::SUPER_ADMIN->value,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @return list<string>
     */
    private function keys(string $sourceId): array
    {
        return DB::table('role_permission_overrides')
            ->where('source_id', $sourceId)
            ->orderBy('menu_key')
            ->pluck('menu_key')
            ->all();
    }

    public function test_the_migration_moves_saved_overrides_to_the_new_keys(): void
    {
        $this->override(self::PLUGIN, 'dixlase-seo.sitemap');
        $this->override(self::PLUGIN, 'dixlase-seo.external');
        $this->override(self::PLUGIN, 'dixlase-seo');
        // Another plugin's rows are left alone, even with a look-alike key.
        $this->override('DixlaseCookie', 'dixlase-seo.sitemap');

        $this->runMigration();

        $this->assertSame(['seo', 'seo.external', 'seo.sitemap'], $this->keys(self::PLUGIN));
        $this->assertSame(['dixlase-seo.sitemap'], $this->keys('DixlaseCookie'));

        $this->runMigration('down');

        $this->assertSame(['dixlase-seo', 'dixlase-seo.external', 'dixlase-seo.sitemap'], $this->keys(self::PLUGIN));
    }

    public function test_an_override_already_under_the_new_key_wins(): void
    {
        $this->override(self::PLUGIN, 'dixlase-seo.sitemap');
        $this->override(self::PLUGIN, 'seo.sitemap');
        // The same key on another site is a different row and still moves.
        $second = Site::create([
            'slug' => 'second',
            'name' => 'Second Site',
            'primary_locale' => 'en',
            'timezone' => 'UTC',
            'is_primary' => false,
            'is_active' => true,
        ]);
        $this->override(self::PLUGIN, 'dixlase-seo.sitemap', $second->id);

        $this->runMigration();

        $this->assertSame(['seo.sitemap', 'seo.sitemap'], $this->keys(self::PLUGIN));
        $this->assertSame(
            2,
            DB::table('role_permission_overrides')->where('source_id', self::PLUGIN)->distinct()->count('site_id'),
            'Each site keeps its own row.'
        );
    }
}
