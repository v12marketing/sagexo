@php
  $eyebrow = $section['eyebrow'] ?? '';
  $headline = $section['headline'] ?? '';
  $style = $section['style'] ?? 'dark';
  $items = $section['items'] ?? [];

  $bgClasses = match($style) {
    'light' => 'bg-gray-50',
    'gradient' => 'bg-gradient-to-br from-indigo-600 to-purple-700',
    default => 'bg-gray-950',
  };
  $textClasses = $style === 'light' ? 'text-gray-900' : 'text-white';
  $subtextClasses = $style === 'light' ? 'text-gray-600' : 'text-gray-300';
  $numberClasses = $style === 'light' ? 'text-indigo-600' : 'text-white';
  $dividerClasses = $style === 'light' ? 'border-gray-200' : 'border-white/10';
@endphp

<section class="{{ $bgClasses }} py-20 lg:py-24">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    @if ($eyebrow || $headline)
      <div class="text-center">
        @if ($eyebrow)
          <p class="text-sm font-semibold tracking-wider {{ $style === 'light' ? 'text-indigo-600' : 'text-indigo-300' }} uppercase">{{ $eyebrow }}</p>
        @endif
        @if ($headline)
          <h2 class="mt-2 text-3xl font-bold tracking-tight {{ $textClasses }} sm:text-4xl">{{ $headline }}</h2>
        @endif
      </div>
    @endif

    @if ($items)
      <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-{{ min(count($items), 4) }}">
        @foreach ($items as $item)
          <div class="text-center">
            <div class="text-4xl font-bold tracking-tight {{ $numberClasses }} sm:text-5xl" data-animate-number>
              {{ $item['number'] }}
            </div>
            <div class="mt-2 text-base font-semibold {{ $textClasses }}">{{ $item['label'] }}</div>
            @if (!empty($item['description']))
              <div class="mt-1 text-sm {{ $subtextClasses }}">{{ $item['description'] }}</div>
            @endif
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
