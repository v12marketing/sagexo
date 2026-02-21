@php
  $eyebrow = $section['eyebrow'] ?? '';
  $headline = $section['headline'] ?? '';
  $description = $section['description'] ?? '';
  $image = $section['image'] ?? null;
  $imagePosition = $section['image_position'] ?? 'right';
  $items = $section['items'] ?? [];
  $cta = $section['cta'] ?? null;
@endphp

<section class="bg-gray-50 py-20 lg:py-28">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
      {{-- Content --}}
      <div class="{{ $imagePosition === 'left' ? 'lg:order-2' : '' }}">
        @if ($eyebrow)
          <p class="text-sm font-semibold tracking-wider text-indigo-600 uppercase">{{ $eyebrow }}</p>
        @endif
        @if ($headline)
          <h2 class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ $headline }}</h2>
        @endif
        @if ($description)
          <p class="mt-4 text-lg text-gray-600">{{ $description }}</p>
        @endif

        @if ($items)
          <dl class="mt-10 space-y-6">
            @foreach ($items as $item)
              <div class="flex gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-600">
                  <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                  </svg>
                </div>
                <div>
                  <dt class="font-semibold text-gray-900">{{ $item['title'] }}</dt>
                  @if (!empty($item['description']))
                    <dd class="mt-1 text-sm leading-relaxed text-gray-600">{{ $item['description'] }}</dd>
                  @endif
                </div>
              </div>
            @endforeach
          </dl>
        @endif

        @if ($cta)
          <div class="mt-10">
            <a href="{{ $cta['url'] }}" @if (!empty($cta['target'])) target="{{ $cta['target'] }}" @endif class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all hover:bg-indigo-500">
              {{ $cta['title'] }}
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
            </a>
          </div>
        @endif
      </div>

      {{-- Image --}}
      <div class="{{ $imagePosition === 'left' ? 'lg:order-1' : '' }}">
        @if ($image)
          <div class="relative">
            <div class="overflow-hidden rounded-2xl shadow-xl">
              <img
                src="{{ $image['sizes']['large'] ?? $image['url'] }}"
                alt="{{ $image['alt'] ?? '' }}"
                class="h-full w-full object-cover"
              >
            </div>
            <div class="absolute -bottom-4 {{ $imagePosition === 'left' ? '-right-4' : '-left-4' }} -z-10 h-full w-full rounded-2xl bg-indigo-100"></div>
          </div>
        @else
          <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600">
            <svg class="h-24 w-24 text-white/30" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
            </svg>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>
