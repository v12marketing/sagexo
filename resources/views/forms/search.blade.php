<form role="search" method="get" class="search-form" action="{{ home_url('/') }}">
  <label>
    <span class="sr-only">
      {{ _x('Search for:', 'label', 'v12ai') }}
    </span>

    <input
      type="search"
      class="search-field"
      placeholder="{!! esc_attr_x('Search &hellip;', 'placeholder', 'v12ai') !!}"
      value="{{ get_search_query() }}"
      name="s"
    >
  </label>

  <button type="submit" class="search-submit">{{ _x('Search', 'submit button', 'v12ai') }}</button>
</form>
