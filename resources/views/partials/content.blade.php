<article @php(post_class('group'))>
  <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition-all hover:shadow-lg">
    @if (has_post_thumbnail())
      <a href="{{ get_permalink() }}" class="block aspect-[3/2] overflow-hidden">
        {!! get_the_post_thumbnail(null, 'card', ['class' => 'h-full w-full object-cover transition-transform duration-300 group-hover:scale-105']) !!}
      </a>
    @endif

    <div class="p-6">
      @if (has_category())
        <div class="mb-3 flex flex-wrap gap-2">
          @foreach (array_slice(get_the_category(), 0, 2) as $cat)
            <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
              {{ $cat->name }}
            </span>
          @endforeach
        </div>
      @endif

      <h2 class="text-lg font-semibold text-gray-900 transition-colors group-hover:text-indigo-600">
        <a href="{{ get_permalink() }}">
          {!! $title !!}
        </a>
      </h2>

      <div class="mt-2 line-clamp-2 text-sm text-gray-600">
        @php(the_excerpt())
      </div>

      <div class="mt-4 flex items-center gap-3 text-sm text-gray-500">
        <time datetime="{{ get_post_time('c', true) }}">{{ get_the_date() }}</time>
        <span>&middot;</span>
        <span>{{ get_the_author() }}</span>
      </div>
    </div>
  </div>
</article>
