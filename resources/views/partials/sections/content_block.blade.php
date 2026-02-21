@php
  $content = $section['content'] ?? '';
  $width = $section['width'] ?? 'default';
  $background = $section['background'] ?? 'white';

  $bgClasses = match($background) {
    'light' => 'bg-gray-50',
    'dark' => 'bg-gray-950 text-white [&_.prose]:prose-invert',
    default => 'bg-white',
  };

  $widthClasses = match($width) {
    'narrow' => 'max-w-3xl',
    'wide' => 'max-w-6xl',
    'full' => 'max-w-full',
    default => 'max-w-4xl',
  };
@endphp

<section class="{{ $bgClasses }} py-16 lg:py-24">
  <div class="mx-auto {{ $widthClasses }} px-4 sm:px-6 lg:px-8">
    @if ($content)
      <div class="prose prose-lg prose-gray mx-auto max-w-none prose-headings:font-bold prose-a:text-indigo-600 prose-a:no-underline hover:prose-a:underline">
        {!! $content !!}
      </div>
    @endif
  </div>
</section>
