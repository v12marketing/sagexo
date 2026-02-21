@php
  $headline = $section['headline'] ?? '';
  $description = $section['description'] ?? '';
  $primaryCta = $section['primary_cta'] ?? null;
  $secondaryCta = $section['secondary_cta'] ?? null;
  $style = $section['style'] ?? 'gradient';

  $bgClasses = match($style) {
    'dark' => 'bg-gray-950',
    'light' => 'bg-white border-y border-gray-200',
    default => 'bg-gradient-to-br from-indigo-600 to-purple-700',
  };
  $headlineClasses = $style === 'light' ? 'text-gray-900' : 'text-white';
  $descClasses = $style === 'light' ? 'text-gray-600' : 'text-indigo-100';
@endphp

<section class="{{ $bgClasses }} relative overflow-hidden py-20 lg:py-24">
  @if ($style !== 'light')
    <div class="absolute inset-0 overflow-hidden">
      <div class="absolute top-0 left-1/2 h-[400px] w-[400px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-white/5 blur-3xl"></div>
      <div class="absolute bottom-0 right-0 h-[300px] w-[300px] translate-x-1/3 translate-y-1/3 rounded-full bg-white/5 blur-3xl"></div>
    </div>
  @endif

  <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
    @if ($headline)
      <h2 class="text-3xl font-bold tracking-tight {{ $headlineClasses }} sm:text-4xl lg:text-5xl">
        {!! $headline !!}
      </h2>
    @endif

    @if ($description)
      <p class="mx-auto mt-4 max-w-2xl text-lg {{ $descClasses }}">
        {{ $description }}
      </p>
    @endif

    @if ($primaryCta || $secondaryCta)
      <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
        @if ($primaryCta)
          <a
            href="{{ $primaryCta['url'] }}"
            @if (!empty($primaryCta['target'])) target="{{ $primaryCta['target'] }}" @endif
            class="{{ $style === 'light'
              ? 'bg-indigo-600 text-white hover:bg-indigo-500 shadow-lg shadow-indigo-600/25'
              : 'bg-white text-indigo-600 hover:bg-gray-50 shadow-lg'
            }} inline-flex items-center gap-2 rounded-lg px-8 py-3.5 text-sm font-semibold transition-all"
          >
            {{ $primaryCta['title'] }}
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
          </a>
        @endif
        @if ($secondaryCta)
          <a
            href="{{ $secondaryCta['url'] }}"
            @if (!empty($secondaryCta['target'])) target="{{ $secondaryCta['target'] }}" @endif
            class="{{ $style === 'light'
              ? 'border-gray-300 text-gray-700 hover:bg-gray-50'
              : 'border-white/25 text-white hover:bg-white/10'
            }} inline-flex items-center gap-2 rounded-lg border bg-transparent px-8 py-3.5 text-sm font-semibold transition-all"
          >
            {{ $secondaryCta['title'] }}
          </a>
        @endif
      </div>
    @endif
  </div>
</section>
