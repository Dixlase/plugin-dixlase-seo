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

@extends('layouts.admin')

@section('content')
<form id="dixlase-seo-base-form" method="POST" action="{{ route('dixlase-seo::admin.seo.base.update') }}">
    @csrf
    @method('PATCH')

    {{-- Basic settings --}}
    <section class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
            <i class="fas fa-cog mr-2"></i>{{ __('dixlase-seo::admin/dixlase-seo/base.section_general') }}
        </h2>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 space-y-6">
            <div>
                <x-form-label for="title_separator" :text="__('dixlase-seo::admin/dixlase-seo/base.title_separator')" :required="true" class="mb-1" />
                <x-form-text
                    name="title_separator"
                    :value="old('title_separator', $settings['title_separator'] ?? '|')"
                    required
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.title_separator_help')" />
            </div>

            <div>
                <x-form-label for="default_title" :text="__('dixlase-seo::admin/dixlase-seo/base.default_title')" class="mb-1" />
                <x-form-text
                    name="default_title"
                    :value="old('default_title', $settings['default_title'] ?? '')"
                    :placeholder="$coreSiteName"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.default_title_help')" />
            </div>

            <div>
                <x-form-label for="default_description" :text="__('dixlase-seo::admin/dixlase-seo/base.default_description')" class="mb-1" />
                <x-form-textarea
                    name="default_description"
                    :value="old('default_description', $settings['default_description'] ?? '')"
                    :placeholder="$coreSiteDescription"
                    rows="3"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.default_description_help')" />
            </div>
        </div>
    </section>

    {{-- OGP / SNS settings --}}
    <section class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
            <i class="fas fa-share-alt mr-2"></i>{{ __('dixlase-seo::admin/dixlase-seo/base.section_ogp') }}
        </h2>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 space-y-6">
            <div>
                <x-form-label for="default_ogp_image" :text="__('dixlase-seo::admin/dixlase-seo/base.default_ogp_image')" class="mb-1" />
                <x-media.picker
                    name="default_ogp_image"
                    :value="old('default_ogp_image', $settings['default_ogp_image'] ?? '')"
                    :media="$defaultOgpImageMedia"
                    aspectRatio="ogp"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.default_ogp_image_help')" />
            </div>

            <div>
                <x-form-label for="default_ogp_image_alt" :text="__('dixlase-seo::admin/dixlase-seo/base.default_ogp_image_alt')" class="mb-1" />
                <x-form-text
                    name="default_ogp_image_alt"
                    :value="old('default_ogp_image_alt', $settings['default_ogp_image_alt'] ?? '')"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.default_ogp_image_alt_help')" />
                <x-form-error :messages="$errors->get('default_ogp_image_alt')" />
            </div>

            <div>
                <x-form-label for="twitter_card_type" :text="__('dixlase-seo::admin/dixlase-seo/base.twitter_card_type')" class="mb-1" />
                <x-form-radio-card-group
                    name="twitter_card_type"
                    :options="$twitterCardOptions"
                    :value="old('twitter_card_type', $settings['twitter_card_type'] ?? 'summary_large_image')"
                    :columns="2"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.twitter_card_type_help')" />
            </div>

            <div>
                <x-form-label for="twitter_site" :text="__('dixlase-seo::admin/dixlase-seo/base.twitter_site')" class="mb-1" />
                <x-form-text
                    name="twitter_site"
                    :value="old('twitter_site', $settings['twitter_site'] ?? '')"
                    placeholder="username"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.twitter_site_help')" />
            </div>

            <div>
                <x-form-label for="fb_app_id" :text="__('dixlase-seo::admin/dixlase-seo/base.fb_app_id')" class="mb-1" />
                <x-form-text
                    name="fb_app_id"
                    :value="old('fb_app_id', $settings['fb_app_id'] ?? '')"
                    inputmode="numeric"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.fb_app_id_help')" />
                <x-form-error :messages="$errors->get('fb_app_id')" />
            </div>
        </div>
    </section>

    {{-- Organization info (JSON-LD) --}}
    <section class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
            <i class="fas fa-building mr-2"></i>{{ __('dixlase-seo::admin/dixlase-seo/base.section_organization') }}
        </h2>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 space-y-6">
            <div>
                <x-form-label for="organization_name" :text="__('dixlase-seo::admin/dixlase-seo/base.organization_name')" class="mb-1" />
                <x-form-text
                    name="organization_name"
                    :value="old('organization_name', $settings['organization_name'] ?? '')"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.organization_name_help')" />
            </div>

            <div>
                <x-form-label for="organization_logo" :text="__('dixlase-seo::admin/dixlase-seo/base.organization_logo')" class="mb-1" />
                <x-media.picker
                    name="organization_logo"
                    :value="old('organization_logo', $settings['organization_logo'] ?? '')"
                    :media="$organizationLogoMedia"
                    aspectRatio="square"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.organization_logo_help')" />
            </div>

            <div>
                <x-form-label for="organization_url" :text="__('dixlase-seo::admin/dixlase-seo/base.organization_url')" class="mb-1" />
                <x-form-text
                    name="organization_url"
                    :value="old('organization_url', $settings['organization_url'] ?? '')"
                    placeholder="https://example.com"
                />
                <x-form-help-text :text="__('dixlase-seo::admin/dixlase-seo/base.organization_url_help')" />
            </div>
        </div>
    </section>
</form>
@endsection

@section('save')
    <x-admin.save-button form="dixlase-seo-base-form" />
@endsection
