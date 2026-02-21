@extends('layouts.app')

@section('content')
  <div class="bg-gradient-to-b from-gray-950 to-indigo-950 py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mx-auto max-w-2xl text-center">
        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
          {!! $title !!}
        </h1>
      </div>
    </div>
  </div>

  <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    @if (! have_posts())
      <x-alert type="warning">
        {!! __('Sorry, no results were found.', 'v12ai') !!}
      </x-alert>

      <div class="mx-auto mt-8 max-w-lg">
        {!! get_search_form(false) !!}
      </div>
    @endif

    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
      @while(have_posts()) @php(the_post())
        @include('partials.content-search')
      @endwhile
    </div>

    <div class="mt-12">
      {!! get_the_posts_navigation() !!}
    </div>
  </div>
@endsection
