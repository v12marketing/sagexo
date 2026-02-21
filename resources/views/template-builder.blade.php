{{--
  Template Name: Page Builder
--}}

@extends('layouts.app')

@section('content')
  @php
    $sections = get_field('page_sections');
  @endphp

  @if ($sections)
    @foreach ($sections as $section)
      @includeIf('partials.sections.' . $section['acf_fc_layout'], ['section' => $section])
    @endforeach
  @endif
@endsection
