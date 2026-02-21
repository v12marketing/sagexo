@php
  $logo = get_field('header_logo', 'option');
  $logoLight = get_field('header_logo_light', 'option');
  $ctaText = get_field('header_cta_text', 'option') ?: 'Get Started';
  $ctaLink = get_field('header_cta_link', 'option');
  $enableTopbar = get_field('header_enable_topbar', 'option');
  $topbarText = get_field('header_topbar_text', 'option');
@endphp

@if ($enableTopbar && $topbarText)
  <div class="bg-indigo-600 px-4 py-2 text-center text-sm text-white">
    {!! $topbarText !!}
  </div>
@endif

<header
  class="header fixed top-0 right-0 left-0 z-50 transition-all duration-300"
  data-header
>
  <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
    {{-- Logo --}}
    <a href="{{ home_url('/') }}" class="relative z-10 flex shrink-0 items-center">
      @if ($logo)
        <img
          src="{{ $logo['url'] }}"
          alt="{{ $logo['alt'] ?: $siteName }}"
          class="header-logo h-8 w-auto transition-opacity duration-300 sm:h-10"
          @if ($logoLight)
            data-logo-dark="{{ $logo['url'] }}"
            data-logo-light="{{ $logoLight['url'] }}"
          @endif
        >
      @else
        <span class="text-2xl font-bold tracking-tight">
          <span class="text-indigo-600">V12</span><span class="header-text-color text-gray-900">&nbsp;AI</span>
        </span>
      @endif
    </a>

    {{-- Desktop Navigation --}}
    @if (has_nav_menu('primary_navigation'))
      <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
        {!! wp_nav_menu([
          'theme_location' => 'primary_navigation',
          'menu_class' => 'flex items-center gap-1',
          'container' => false,
          'echo' => false,
        ]) !!}
      </nav>
    @endif

    <div class="flex items-center gap-4">
      {{-- CTA Button --}}
      @if ($ctaLink)
        <a
          href="{{ $ctaLink['url'] }}"
          @if (!empty($ctaLink['target'])) target="{{ $ctaLink['target'] }}" @endif
          class="hidden rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-indigo-500 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 sm:inline-flex"
        >
          {{ $ctaText }}
        </a>
      @endif

      {{-- Mobile Menu Toggle --}}
      <button
        type="button"
        class="relative z-10 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700 lg:hidden"
        data-mobile-toggle
        aria-label="Toggle navigation"
      >
        <svg class="hamburger-icon h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
        <svg class="close-icon hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
  </div>

  {{-- Mobile Navigation --}}
  <div class="mobile-nav hidden lg:hidden" data-mobile-nav>
    <div class="bg-white px-4 pb-6 pt-2 shadow-xl">
      @if (has_nav_menu('primary_navigation'))
        {!! wp_nav_menu([
          'theme_location' => 'primary_navigation',
          'menu_class' => 'space-y-1',
          'container' => false,
          'echo' => false,
        ]) !!}
      @endif

      @if ($ctaLink)
        <div class="mt-4 border-t border-gray-100 pt-4">
          <a
            href="{{ $ctaLink['url'] }}"
            class="block w-full rounded-lg bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
          >
            {{ $ctaText }}
          </a>
        </div>
      @endif
    </div>
  </div>
</header>

{{-- Spacer for fixed header --}}
<div class="h-[72px]"></div>
