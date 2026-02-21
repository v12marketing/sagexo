@php
  $eyebrow = $section['eyebrow'] ?? '';
  $headline = $section['headline'] ?? '';
  $description = $section['description'] ?? '';
  $items = $section['items'] ?? [];
@endphp

<section class="bg-white py-20 lg:py-28">
  <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
    @if ($eyebrow || $headline || $description)
      <div class="text-center">
        @if ($eyebrow)
          <p class="text-sm font-semibold tracking-wider text-indigo-600 uppercase">{{ $eyebrow }}</p>
        @endif
        @if ($headline)
          <h2 class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ $headline }}</h2>
        @endif
        @if ($description)
          <p class="mt-4 text-lg text-gray-600">{{ $description }}</p>
        @endif
      </div>
    @endif

    @if ($items)
      <div class="mt-12 divide-y divide-gray-200" data-faq>
        @foreach ($items as $index => $item)
          <div class="faq-item" data-faq-item>
            <button
              type="button"
              class="flex w-full items-center justify-between py-6 text-left"
              data-faq-toggle
              aria-expanded="false"
            >
              <span class="pr-8 text-base font-semibold text-gray-900">{{ $item['question'] }}</span>
              <svg class="faq-icon h-5 w-5 shrink-0 text-gray-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
              </svg>
            </button>
            <div class="faq-content hidden pb-6" data-faq-content>
              <div class="prose prose-sm prose-gray max-w-none text-gray-600">
                {!! $item['answer'] !!}
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
