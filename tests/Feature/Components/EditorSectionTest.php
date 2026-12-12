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

namespace Plugins\DixlaseSEO\Tests\Feature\Components;

use App\DTO\PluginIntegration\SeoMetaDTO;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

/**
 * <x-dixlase-seo::editor-section> renders the whole SEO section of a content
 * editor: the sidebar section, its summary and the meta fields inside.
 */
class EditorSectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        app()->setLocale('en');

        // The plugin's provider is not booted in this suite; register its
        // components and translations as the other tests do.
        Blade::anonymousComponentPath(base_path('plugins/DixlaseSEO/resources/views/components'), 'dixlase-seo');
        $this->app['view']->addNamespace('dixlase-seo', base_path('plugins/DixlaseSEO/resources/views'));
        $this->app['translator']->addNamespace('dixlase-seo', base_path('plugins/DixlaseSEO/lang'));
    }

    public function test_an_empty_section_says_nothing_is_set(): void
    {
        $html = Blade::render('<x-dixlase-seo::editor-section rememberKey="my-plugin.post.seo" />');

        $this->assertStringContainsString('x-data="contentEditorSidebarSection"', $html);
        $this->assertStringContainsString('data-remember-key="my-plugin.post.seo"', $html);
        $this->assertStringContainsString('SEO Settings', $html);
        $this->assertStringContainsString('Not set', $html);
        $this->assertStringContainsString('name="seo_meta[description]"', $html);
        $this->assertStringContainsString('name="seo_meta[ogp_media_id]"', $html);
        // The section carries the title; the fields' own heading is left out.
        $this->assertSame(1, substr_count($html, 'SEO Settings'));
    }

    public function test_a_stored_description_is_shown_and_summarised(): void
    {
        $html = Blade::render('<x-dixlase-seo::editor-section :seoMeta="$meta" />', [
            'meta' => new SeoMetaDTO(description: 'About our team'),
        ]);

        $this->assertStringContainsString('About our team', $html);
        $this->assertStringContainsString('>Set<', $html);
    }

    public function test_the_fields_on_their_own_keep_their_heading(): void
    {
        $html = Blade::render('<x-dixlase-seo::meta-fields />');

        $this->assertStringContainsString('SEO Settings', $html);
    }
}
