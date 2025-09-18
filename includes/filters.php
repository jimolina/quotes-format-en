<?php
/**
 * Filters for customizing WordPress frontend behavior.
 *
 * @package Quotes_Format_EN
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hook into blocks and common frontend filters so we catch the final HTML.
 */
add_filter( 'render_block', 'qfe_replace_curly_quotes_in_block', 9999, 2 );
add_filter( 'the_content', 'qfe_replace_curly_quotes', 9999 );
add_filter( 'the_excerpt', 'qfe_replace_curly_quotes', 9999 );
add_filter( 'comment_text', 'qfe_replace_curly_quotes', 9999 );

/**
 * Returns arrays of search/replace values (covers chars, named entities,
 * numeric entities and some amp-encoded variants).
 *
 * @return array Two-element array: [0] => search[], [1] => replace[]
 */
function qfe_get_quote_search_replace() {
	$search = array(
		// double quotes - literal
		'«', '»', '“', '”',
		// double quotes - named entities
		'&laquo;', '&raquo;', '&ldquo;', '&rdquo;',
		// double quotes - numeric entities
		'&#171;', '&#187;', '&#8220;', '&#8221;',
		// amp-encoded (double-encoded) named entities
		'&amp;laquo;', '&amp;raquo;', '&amp;ldquo;', '&amp;rdquo;',

		// single quotes - literal
		'‘', '’',
		// single quotes - named entities
		'&lsquo;', '&rsquo;',
		// single quotes - numeric entities
		'&#8216;', '&#8217;',
		// amp-encoded single named entities
		'&amp;lsquo;', '&amp;rsquo;',
	);

	$replace = array(
		// double -> straight
		'"', '"', '"', '"',
		// named -> "
		'"', '"', '"', '"',
		// numeric -> "
		'"', '"', '"', '"',
		// amp-encoded -> "
		'"', '"', '"', '"',

		// singles -> straight apostrophe
		"'", "'",
		"'", "'",
		"'", "'",
	);

	return array( $search, $replace );
}

/**
 * Replace curly/angled quotes with straight quotes in a block of HTML/content.
 *
 * @param string $content HTML content.
 * @return string Modified content.
 */
function qfe_replace_curly_quotes( $content ) {
	// Don't touch admin screens or non-public API requests
	if ( is_admin() && ! wp_doing_ajax() && ! wp_is_json_request() ) {
		return $content;
	}

	list( $search, $replace ) = qfe_get_quote_search_replace();

	// Replace occurrences (both characters and entities)
	$content = str_replace( $search, $replace, $content );

	return $content;
}

/**
 * Apply the same replacement at render_block level (covers block output).
 *
 * @param string $block_content Block HTML.
 * @param array  $block Block data array.
 * @return string Modified block HTML.
 */
function qfe_replace_curly_quotes_in_block( $block_content, $block ) {
	return qfe_replace_curly_quotes( $block_content );
}
