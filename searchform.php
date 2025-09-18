<?php
/**
 * The template for displaying the Search Form.

 * @package Tribo
 */
?>
<form role="search" method="get" class="search-form form-inline" action="<?php echo esc_url( home_url( '/' ) ) ?>">
  <div class="form-group">
  	<label class="screen-reader-text" for="s"><?php _x( 'Search for:', 'label' )?></label>
    <input type="search" class="search-field form-control" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder' ) ?>" value="<?php echo get_search_query() ?>" name="s" />
  </div>
  <button type="submit" class="search-submit btn btn-default">Buscar</button>
</form>