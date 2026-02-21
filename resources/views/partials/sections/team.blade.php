@php
  $eyebrow = $section['eyebrow'] ?? '';
  $headline = $section['headline'] ?? '';
  $description = $section['description'] ?? '';
  $members = $section['members'] ?? [];
@endphp

<section class="bg-gray-50 py-20 lg:py-28">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    @if ($eyebrow || $headline || $description)
      <div class="mx-auto max-w-2xl text-center">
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

    @if ($members)
      <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($members as $member)
          <div class="group text-center">
            <div class="relative mx-auto mb-4 h-48 w-48 overflow-hidden rounded-2xl bg-gray-200">
              @if (!empty($member['photo']))
                <img
                  src="{{ $member['photo']['sizes']['team'] ?? $member['photo']['url'] }}"
                  alt="{{ $member['name'] }}"
                  class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                >
              @else
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-400 to-purple-500 text-4xl font-bold text-white">
                  {{ mb_substr($member['name'], 0, 1) }}
                </div>
              @endif
            </div>

            <h3 class="text-lg font-semibold text-gray-900">{{ $member['name'] }}</h3>
            @if (!empty($member['role']))
              <p class="mt-1 text-sm text-indigo-600">{{ $member['role'] }}</p>
            @endif
            @if (!empty($member['bio']))
              <p class="mt-2 text-sm text-gray-600">{{ $member['bio'] }}</p>
            @endif

            @if (!empty($member['linkedin']) || !empty($member['twitter']))
              <div class="mt-3 flex items-center justify-center gap-3">
                @if (!empty($member['linkedin']))
                  <a href="{{ $member['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 transition-colors hover:text-indigo-600" aria-label="{{ $member['name'] }} LinkedIn">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                  </a>
                @endif
                @if (!empty($member['twitter']))
                  <a href="{{ $member['twitter'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 transition-colors hover:text-indigo-600" aria-label="{{ $member['name'] }} Twitter">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                  </a>
                @endif
              </div>
            @endif
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
