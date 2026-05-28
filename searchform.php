<?php
/**
 * Search form
 *
 * @package MinimalRead
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="search-field"><?php esc_html_e( 'Поиск:', 'minimal-read' ); ?></label>
	<input id="search-field" class="search-form__input" type="search" placeholder="<?php esc_attr_e( 'Поиск по блогу…', 'minimal-read' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="search-form__submit"><?php esc_html_e( 'Найти', 'minimal-read' ); ?></button>
</form>
