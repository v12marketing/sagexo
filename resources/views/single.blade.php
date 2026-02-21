@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    {{-- Hero --}}
    <div class="bg-gradient-to-b from-gray-950 to-indigo-950 py-16 lg:py-24">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
          @if (has_category())
            <div class="mb-4 flex flex-wrap items-center justify-center gap-2">
              @foreach (get_the_category() as $cat)
                <a href="{{ get_category_link($cat->term_id) }}" class="rounded-full bg-indigo-500/20 px-3 py-1 text-xs font-medium text-indigo-300 transition-colors hover:bg-indigo-500/30">
                  {{ $cat->name }}
                </a>
              @endforeach
            </div>
          @endif

          <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
            {!! $title !!}
          </h1>

          <div class="mt-6">
            @include('partials.entry-meta')
          </div>
        </div>
      </div>
    </div>

    {{-- Featured Image --}}
    @if (has_post_thumbnail())
      <div class="mx-auto -mt-8 max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-2xl shadow-xl">
          {!! get_the_post_thumbnail(null, 'large', ['class' => 'w-full h-auto object-cover']) !!}
        </div>
      </div>
    @endif

    {{-- Content --}}
    <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
      @includeFirst(['partials.content-single-' . get_post_type(), 'partials.content-single'])
    </div>
  @endwhile
@endsection
