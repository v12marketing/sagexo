<div class="prose prose-lg prose-gray mx-auto max-w-none prose-headings:font-bold prose-a:text-indigo-600 prose-a:no-underline hover:prose-a:underline prose-img:rounded-xl">
  @php(the_content())
</div>

@if ($pagination())
  <nav class="page-nav mt-8" aria-label="Page">
    {!! $pagination !!}
  </nav>
@endif
