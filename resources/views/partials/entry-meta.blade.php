<div class="flex items-center justify-center gap-4 text-sm text-gray-300">
  <div class="flex items-center gap-2">
    {!! get_avatar(get_the_author_meta('ID'), 32, '', '', ['class' => 'h-8 w-8 rounded-full ring-2 ring-white/10']) !!}
    <a href="{{ get_author_posts_url(get_the_author_meta('ID')) }}" class="font-medium text-white hover:text-indigo-300">
      {{ get_the_author() }}
    </a>
  </div>

  <span class="text-gray-500">&middot;</span>

  <time class="dt-published" datetime="{{ get_post_time('c', true) }}">
    {{ get_the_date() }}
  </time>

  @php($readTime = ceil(str_word_count(wp_strip_all_tags(get_the_content())) / 200))
  @if ($readTime > 0)
    <span class="text-gray-500">&middot;</span>
    <span>{{ sprintf(__('%d min read', 'v12ai'), $readTime) }}</span>
  @endif
</div>
