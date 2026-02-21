<article @php(post_class('h-entry'))>
  <div class="prose prose-lg prose-gray mx-auto max-w-none prose-headings:font-bold prose-a:text-indigo-600 prose-a:no-underline hover:prose-a:underline prose-img:rounded-xl">
    @php(the_content())
  </div>

  @if ($pagination())
    <footer class="mt-8">
      <nav class="page-nav" aria-label="Page">
        {!! $pagination !!}
      </nav>
    </footer>
  @endif

  {{-- Post Tags --}}
  @if (has_tag())
    <div class="mt-8 flex flex-wrap items-center gap-2 border-t border-gray-200 pt-8">
      <span class="text-sm font-medium text-gray-700">{{ __('Tags:', 'v12ai') }}</span>
      @foreach (get_the_tags() as $tag)
        <a href="{{ get_tag_link($tag->term_id) }}" class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 transition-colors hover:bg-indigo-50 hover:text-indigo-700">
          {{ $tag->name }}
        </a>
      @endforeach
    </div>
  @endif

  {{-- Author Bio --}}
  @if (get_the_author_meta('description'))
    <div class="mt-8 flex items-start gap-4 rounded-2xl bg-gray-50 p-6">
      {!! get_avatar(get_the_author_meta('ID'), 64, '', '', ['class' => 'h-16 w-16 rounded-full']) !!}
      <div>
        <p class="font-semibold text-gray-900">{{ get_the_author() }}</p>
        <p class="mt-1 text-sm text-gray-600">{{ get_the_author_meta('description') }}</p>
      </div>
    </div>
  @endif

  @php(comments_template())
</article>
