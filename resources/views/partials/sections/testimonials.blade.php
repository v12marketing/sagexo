@php
  $eyebrow = $section['eyebrow'] ?? '';
  $headline = $section['headline'] ?? '';
  $items = $section['items'] ?? [];
@endphp

<section class="bg-white py-20 lg:py-28">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    @if ($eyebrow || $headline)
      <div class="mx-auto max-w-2xl text-center">
        @if ($eyebrow)
          <p class="text-sm font-semibold tracking-wider text-indigo-600 uppercase">{{ $eyebrow }}</p>
        @endif
        @if ($headline)
          <h2 class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ $headline }}</h2>
        @endif
      </div>
    @endif

    @if ($items)
      <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $item)
          <div class="flex flex-col rounded-2xl border border-gray-100 bg-white p-8 shadow-sm">
            {{-- Rating --}}
            @if (!empty($item['rating']))
              <div class="mb-4 flex gap-1">
                @for ($i = 0; $i < (int) $item['rating']; $i++)
                  <svg class="h-5 w-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                  </svg>
                @endfor
              </div>
            @endif

            {{-- Quote --}}
            <blockquote class="flex-1 text-gray-700 leading-relaxed">
              &ldquo;{{ $item['quote'] }}&rdquo;
            </blockquote>

            {{-- Author --}}
            <div class="mt-6 flex items-center gap-3 border-t border-gray-100 pt-6">
              @if (!empty($item['avatar']))
                <img src="{{ $item['avatar']['sizes']['thumbnail'] ?? $item['avatar']['url'] }}" alt="{{ $item['author'] }}" class="h-10 w-10 rounded-full object-cover">
              @else
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-600">
                  {{ mb_substr($item['author'], 0, 1) }}
                </div>
              @endif
              <div>
                <div class="text-sm font-semibold text-gray-900">{{ $item['author'] }}</div>
                @if (!empty($item['role']) || !empty($item['company']))
                  <div class="text-sm text-gray-500">
                    {{ $item['role'] }}{{ !empty($item['role']) && !empty($item['company']) ? ', ' : '' }}{{ $item['company'] }}
                  </div>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
