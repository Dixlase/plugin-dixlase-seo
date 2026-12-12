{{--
This file is part of Dixlase SEO.

Copyright (C) 2026 exc-D inc. and Dixlase contributors
https://exc-d.com

Dixlase SEO is dual-licensed. You may use this file under either:

  (a) the GNU General Public License version 3 or later, as published
      by the Free Software Foundation; or

  (b) a commercial license agreement obtained from exc-D inc.

Unless you have entered into a commercial license agreement, this
file is governed by the GPL terms below.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program. If not, see <https://www.gnu.org/licenses/>.
--}}

{{--
The whole SEO section of a content editor's right sidebar: a collapsible
<x-content-editor.sidebar-section> with the SEO title and icon, a summary
of whether anything is set, the seo_meta fields as its error fields, and
<x-dixlase-seo::meta-fields> inside.

Embed it with <x-dynamic-component component="dixlase-seo::editor-section">
so the view still compiles without this plugin. The server side (whether
to show it, the form data, saving) is core's App\Services\Seo\ContentSeoMeta;
its formData() gives the three props below.

seoMeta      The stored SeoMetaDTO, or null
seoOgpMedia  The OGP image's media record, or null
fieldPrefix  Input name prefix, "seo_meta" by default
rememberKey  Key the open/closed state is remembered under (optional)
open         Initial state when nothing is remembered
title        Overrides the section title
--}}

@props([
    'seoMeta' => null,
    'seoOgpMedia' => null,
    'fieldPrefix' => 'seo_meta',
    'rememberKey' => null,
    'open' => false,
    'title' => null,
])

@php
    $description = old($fieldPrefix.'.description', $seoMeta?->description);
    $ogpMediaId = old($fieldPrefix.'.ogp_media_id', $seoMeta?->ogpMediaId);
    $summary = filled($description) || filled($ogpMediaId)
        ? __('dixlase-seo::components/meta-fields.summary_set')
        : __('dixlase-seo::components/meta-fields.summary_none');
@endphp

<x-content-editor.sidebar-section
    :title="$title ?? __('dixlase-seo::components/meta-fields.section_title')"
    icon="fas fa-magnifying-glass"
    :open="$open"
    :summary="$summary"
    :errorFields="[$fieldPrefix, $fieldPrefix.'.*']"
    :rememberKey="$rememberKey"
    {{ $attributes }}
>
    <x-dixlase-seo::meta-fields
        :description="$seoMeta?->description"
        :ogpMediaId="$seoMeta?->ogpMediaId"
        :ogpMedia="$seoOgpMedia"
        :fieldPrefix="$fieldPrefix"
        :showHeading="false"
    />
</x-content-editor.sidebar-section>
