@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    <div class="bg-gradient-to-b from-gray-950 to-indigo-950 py-16 lg:py-24">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
          <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
            {!! $title !!}
          </h1>
        </div>
      </div>
    </div>

    <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
      @includeFirst(['partials.content-page', 'partials.content'])
    </div>
  @endwhile
@endsection
