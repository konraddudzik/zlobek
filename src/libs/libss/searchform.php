<?php
/**
 * Custom search form – tylko dla postów
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="hidden" name="post_type" value="post">

	<label class="search-form__label">
		<span class="screen-reader-text"><?php _e( 'Szukaj:', 'zlobek' ); ?></span>

		<input type="search"
			class="search-form__input"
			placeholder="<?php esc_attr_e( 'Czego szukasz? np. “ile ważny jest operat”', 'zlobek' ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			name="s"
			required>
	</label>

	<div class="search-form__suggestions" hidden></div>

	<button type="submit" class="search-form__button" aria-label="<?php esc_attr_e( 'Szukaj', 'zlobek' ); ?>">
		Szukaj
	</button>
</form>
