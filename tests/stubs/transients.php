<?php
/**
 * In-memory object cache, so transients work without a database.
 *
 * @package Dashboard-Changelog
 */

$GLOBALS['dc_test_cache'] = [];
wp_using_ext_object_cache( true );

function wp_cache_get( $key, $group = '', $force = false, &$found = null ) {
	$found = isset( $GLOBALS['dc_test_cache'][ $group ][ $key ] );
	return $found ? $GLOBALS['dc_test_cache'][ $group ][ $key ] : false;
}

function wp_cache_set( $key, $data, $group = '', $expire = 0 ) {
	$GLOBALS['dc_test_cache'][ $group ][ $key ] = $data;
	return true;
}

function wp_cache_delete( $key, $group = '' ) {
	unset( $GLOBALS['dc_test_cache'][ $group ][ $key ] );
	return true;
}
