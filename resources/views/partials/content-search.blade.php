<article @php(post_class('group'))>
  <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all hover:shadow-md">
    <div class="flex items-start gap-4">
      @if (has_post_thumbnail())
        <a href="{{ get_permalink() }}" class="block h-20 w-20 shrink-0 overflow-hidden rounded-lg">
          {!! get_the_post_thumbnail(null, 'thumbnail', ['class' => 'h-full w-full object-cover']) !!}
        </a>
      @endif

      <div class="min-w-0 flex-1">
        <span class="text-xs font-medium text-indigo-600 uppercase">{{ get_post_type_object(get_post_type())->labels->singular_name }}</span>

        <h2 class="mt-1 text-base font-semibold text-gray-900 transition-colors group-hover:text-indigo-600">
          <a href="{{ get_permalink() }}">
            {!! $title !!}
          </a>
        </h2>

        <div class="mt-1 line-clamp-2 text-sm text-gray-600">
          @php(the_excerpt())
        </div>
      </div>
    </div>
  </div>
</article>
