@if (! post_password_required())
  <section id="comments" class="mt-12 border-t border-gray-200 pt-12">
    @if ($responses())
      <h2 class="text-xl font-bold text-gray-900">
        {!! $title !!}
      </h2>

      <ol class="mt-8 space-y-6">
        {!! $responses !!}
      </ol>

      @if ($paginated())
        <nav class="mt-6" aria-label="Comment">
          <ul class="flex items-center gap-4">
            @if ($previous())
              <li>
                {!! $previous !!}
              </li>
            @endif

            @if ($next())
              <li>
                {!! $next !!}
              </li>
            @endif
          </ul>
        </nav>
      @endif
    @endif

    @if ($closed())
      <x-alert type="warning">
        {!! __('Comments are closed.', 'v12ai') !!}
      </x-alert>
    @endif

    <div class="mt-8">
      @php(comment_form())
    </div>
  </section>
@endif
