@php
  $eyebrow = $section['eyebrow'] ?? '';
  $headline = $section['headline'] ?? '';
  $items = $section['items'] ?? [];
@endphp

<section class="bg-white py-16 lg:py-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    @if ($eyebrow || $headline)
      <div class="text-center">
        @if ($eyebrow)
          <p class="text-sm font-semibold tracking-wider text-indigo-600 uppercase">{{ $eyebrow }}</p>
        @endif
        @if ($headline)
          <h2 class="mt-2 text-lg font-semibold text-gray-900">{{ $headline }}</h2>
        @endif
      </div>
    @endif

    @if ($items)
      <div class="mt-10 flex flex-wrap items-center justify-center gap-x-12 gap-y-8">
        @foreach ($items as $item)
          @if (!empty($item['logo']))
            @if (!empty($item['url']))
              <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="block grayscale transition-all hover:grayscale-0" title="{{ $item['name'] ?? '' }}">
                <img src="{{ $item['logo']['url'] }}" alt="{{ $item['name'] ?? $item['logo']['alt'] ?? '' }}" class="h-8 w-auto object-contain sm:h-10">
              </a>
            @else
              <div class="grayscale transition-all hover:grayscale-0" title="{{ $item['name'] ?? '' }}">
                <img src="{{ $item['logo']['url'] }}" alt="{{ $item['name'] ?? $item['logo']['alt'] ?? '' }}" class="h-8 w-auto object-contain sm:h-10">
              </div>
            @endif
          @endif
        @endforeach
      </div>
    @endif
  </div>
</section>
