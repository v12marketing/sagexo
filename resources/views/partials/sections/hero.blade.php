@php
  $eyebrow = $section['eyebrow'] ?? '';
  $headline = $section['headline'] ?? '';
  $description = $section['description'] ?? '';
  $primaryCta = $section['primary_cta'] ?? null;
  $secondaryCta = $section['secondary_cta'] ?? null;
  $image = $section['image'] ?? null;
  $style = $section['style'] ?? 'gradient';
@endphp

<section class="relative overflow-hidden {{ $style === 'gradient' ? 'bg-gradient-to-br from-gray-950 via-indigo-950 to-gray-900' : ($style === 'image' ? 'bg-gray-950' : 'bg-white') }}">
  {{-- Background decoration --}}
  @if ($style === 'gradient')
    <div class="absolute inset-0 overflow-hidden">
      <div class="absolute -top-1/2 left-1/2 h-[800px] w-[800px] -translate-x-1/2 rounded-full bg-indigo-500/10 blur-3xl"></div>
      <div class="absolute top-1/4 -right-1/4 h-[600px] w-[600px] rounded-full bg-purple-500/10 blur-3xl"></div>
      <div class="absolute -bottom-1/4 -left-1/4 h-[500px] w-[500px] rounded-full bg-blue-500/10 blur-3xl"></div>
    </div>
  @endif

  @if ($style === 'image' && $image)
    <div class="absolute inset-0">
      <img src="{{ $image['sizes']['hero'] ?? $image['url'] }}" alt="" class="h-full w-full object-cover">
      <div class="absolute inset-0 bg-gray-950/70"></div>
    </div>
  @endif

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    @if ($style === 'split' && $image)
      {{-- Split layout --}}
      <div class="grid min-h-[600px] items-center gap-12 py-20 lg:grid-cols-2 lg:py-28">
        <div>
          @if ($eyebrow)
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-4 py-1.5 text-sm font-medium text-indigo-700">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
              {{ $eyebrow }}
            </div>
          @endif

          @if ($headline)
            <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
              {!! $headline !!}
            </h1>
          @endif

          @if ($description)
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-gray-600">
              {{ $description }}
            </p>
          @endif

          @if ($primaryCta || $secondaryCta)
            <div class="mt-8 flex flex-wrap items-center gap-4">
              @if ($primaryCta)
                <a href="{{ $primaryCta['url'] }}" @if (!empty($primaryCta['target'])) target="{{ $primaryCta['target'] }}" @endif class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition-all hover:bg-indigo-500 hover:shadow-xl hover:shadow-indigo-600/30">
                  {{ $primaryCta['title'] }}
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </a>
              @endif
              @if ($secondaryCta)
                <a href="{{ $secondaryCta['url'] }}" @if (!empty($secondaryCta['target'])) target="{{ $secondaryCta['target'] }}" @endif class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 transition-all hover:bg-gray-50">
                  {{ $secondaryCta['title'] }}
                </a>
              @endif
            </div>
          @endif
        </div>

        <div class="relative">
          <div class="overflow-hidden rounded-2xl shadow-2xl">
            <img src="{{ $image['sizes']['large'] ?? $image['url'] }}" alt="{{ $image['alt'] ?? '' }}" class="h-full w-full object-cover">
          </div>
          <div class="absolute -bottom-4 -left-4 -z-10 h-full w-full rounded-2xl bg-indigo-100"></div>
        </div>
      </div>
    @else
      {{-- Centered layout (gradient / image bg) --}}
      <div class="flex min-h-[600px] flex-col items-center justify-center py-24 text-center lg:py-32">
        @if ($eyebrow)
          <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-1.5 text-sm font-medium text-indigo-300 backdrop-blur-sm">
            <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
            {{ $eyebrow }}
          </div>
        @endif

        @if ($headline)
          <h1 class="mx-auto max-w-4xl text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-7xl">
            {!! $headline !!}
          </h1>
        @endif

        @if ($description)
          <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-gray-300">
            {{ $description }}
          </p>
        @endif

        @if ($primaryCta || $secondaryCta)
          <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
            @if ($primaryCta)
              <a href="{{ $primaryCta['url'] }}" @if (!empty($primaryCta['target'])) target="{{ $primaryCta['target'] }}" @endif class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-8 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition-all hover:bg-indigo-500 hover:shadow-xl hover:shadow-indigo-600/30">
                {{ $primaryCta['title'] }}
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
              </a>
            @endif
            @if ($secondaryCta)
              <a href="{{ $secondaryCta['url'] }}" @if (!empty($secondaryCta['target'])) target="{{ $secondaryCta['target'] }}" @endif class="inline-flex items-center gap-2 rounded-lg border border-white/20 bg-white/5 px-8 py-3.5 text-sm font-semibold text-white backdrop-blur-sm transition-all hover:bg-white/10">
                {{ $secondaryCta['title'] }}
              </a>
            @endif
          </div>
        @endif
      </div>
    @endif
  </div>
</section>
