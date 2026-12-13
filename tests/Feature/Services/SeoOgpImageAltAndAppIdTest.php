<?php

/**
 * This file is part of Dixlase SEO.
 *
 * Copyright (C) 2026 exc-D inc. and Dixlase contributors
 * https://exc-d.com
 *
 * Dixlase SEO is dual-licensed. You may use this file under either:
 *
 *   (a) the GNU General Public License version 3 or later, as published
 *       by the Free Software Foundation; or
 *
 *   (b) a commercial license agreement obtained from exc-D inc.
 *
 * Unless you have entered into a commercial license agreement, this
 * file is governed by the GPL terms below.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

namespace Plugins\DixlaseSEO\Tests\Feature\Services;

use App\Contracts\Repositories\MediaRepositoryInterface;
use App\Models\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Plugins\DixlaseSEO\App\Models\DixlaseSeoSetting;
use Plugins\DixlaseSEO\App\Services\SeoContext;
use Plugins\DixlaseSEO\App\Services\SeoMetaGenerator;
use Tests\TestCase;

/**
 * og:image:alt follows the image actually shown, and fb:app_id is emitted
 * only when set (#95).
 */
class SeoOgpImageAltAndAppIdTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['dixlase_seo' => require base_path('plugins/DixlaseSEO/config/dixlase_seo.php')]);

        $this->artisan('migrate', [
            '--path' => base_path('plugins/DixlaseSEO/database/migrations'),
            '--realpath' => true,
        ]);

        // The plugin's service provider is not booted here; bind the
        // context the way it would.
        app()->instance(SeoContext::class, new SeoContext());
    }

    public function test_no_alt_or_app_id_by_default(): void
    {
        $output = (new SeoMetaGenerator())->generate('https://example.com/');

        $this->assertStringNotContainsString('og:image:alt', $output);
        $this->assertStringNotContainsString('twitter:image:alt', $output);
        $this->assertStringNotContainsString('fb:app_id', $output);
    }

    public function test_default_alt_describes_the_site_wide_image(): void
    {
        DixlaseSeoSetting::setValue('default_ogp_image', '5');
        DixlaseSeoSetting::setValue('default_ogp_image_alt', 'Dixlase logo & tagline');

        $output = $this->generatorWith([5 => ['site.png', 'Media library alt']])->generate('https://example.com/');

        $this->assertStringContainsString('<meta property="og:image:alt" content="Dixlase logo &amp; tagline">', $output);
        $this->assertStringContainsString('<meta name="twitter:image:alt" content="Dixlase logo &amp; tagline">', $output);
    }

    public function test_default_image_falls_back_to_its_media_alt_text(): void
    {
        DixlaseSeoSetting::setValue('default_ogp_image', '5');

        $output = $this->generatorWith([5 => ['site.png', 'Media library alt']])->generate('https://example.com/');

        $this->assertStringContainsString('<meta property="og:image:alt" content="Media library alt">', $output);
    }

    public function test_default_alt_also_describes_the_bundled_image(): void
    {
        DixlaseSeoSetting::setValue('default_ogp_image_alt', 'Bundled card');

        $output = (new SeoMetaGenerator())->generate('https://example.com/');

        $this->assertStringContainsString(url('assets/images/default-ogp.png'), $output);
        $this->assertStringContainsString('<meta property="og:image:alt" content="Bundled card">', $output);
    }

    public function test_a_page_image_uses_its_own_alt_never_the_default(): void
    {
        DixlaseSeoSetting::setValue('default_ogp_image_alt', 'Site-wide description');
        app(SeoContext::class)->setOgpMediaId(11);

        $output = $this->generatorWith([11 => ['entity.jpg', 'Page photo']])->generate('https://example.com/page');

        $this->assertStringContainsString('<meta property="og:image:alt" content="Page photo">', $output);
        $this->assertStringNotContainsString('Site-wide description', $output);
    }

    public function test_a_page_image_without_alt_text_emits_no_alt(): void
    {
        DixlaseSeoSetting::setValue('default_ogp_image_alt', 'Site-wide description');
        app(SeoContext::class)->setOgpMediaId(11);

        $output = $this->generatorWith([11 => ['entity.jpg', null]])->generate('https://example.com/page');

        $this->assertStringNotContainsString('og:image:alt', $output);
    }

    public function test_fb_app_id_is_emitted_when_set(): void
    {
        DixlaseSeoSetting::setValue('fb_app_id', '1234567890');

        $output = (new SeoMetaGenerator())->generate('https://example.com/');

        $this->assertStringContainsString('<meta property="fb:app_id" content="1234567890">', $output);
    }

    /**
     * @param  array<int, array{0: string, 1: ?string}>  $media  id => [path, alt_text]
     */
    private function generatorWith(array $media): SeoMetaGenerator
    {
        $repository = $this->createStub(MediaRepositoryInterface::class);
        $repository->method('find')->willReturnCallback(
            function (int $id) use ($media): ?Media {
                if (! isset($media[$id])) {
                    return null;
                }

                $row = new Media();
                $row->path = $media[$id][0];
                $row->alt_text = $media[$id][1];

                return $row;
            }
        );

        return new SeoMetaGenerator(null, $repository);
    }
}
