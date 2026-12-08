<form role="search" method="get" class="search-form" action="{{ home_url('/') }}">
  <label>
    <span class="sr-only">
      {{ _x('Buscar:', 'label', 'dea') }}
    </span>

    <input
      type="search"
      placeholder="{!! esc_attr_x('Buscar produtos&hellip;', 'placeholder', 'dea') !!}"
      value="{!! get_search_query() !!}"
      name="s"
    >
  </label>

  <button>{{ _x('Buscar', 'submit button', 'dea') }}</button>
</form>
