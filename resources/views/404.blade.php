@extends('layouts.app')

@section('content')
  <div class="flex min-h-[60vh] items-center justify-center py-24">
    <div class="mx-auto max-w-lg px-4 text-center sm:px-6">
      <p class="text-7xl font-bold text-indigo-600">404</p>
      <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
        {{ __('Page not found', 'v12ai') }}
      </h1>
      <p class="mt-4 text-lg text-gray-600">
        {{ __("Sorry, we couldn't find the page you're looking for.", 'v12ai') }}
      </p>
      <div class="mt-8">
        <a href="{{ home_url('/') }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all hover:bg-indigo-500">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
          {{ __('Back to home', 'v12ai') }}
        </a>
      </div>
    </div>
  </div>
@endsection
