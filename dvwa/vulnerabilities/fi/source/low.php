<?php

require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/SafePath.php';

if( isset( $_GET[ 'page' ] ) ) {
	$file = SafePath::resolveInclude(
		is_string( $_GET[ 'page' ] ) ? $_GET[ 'page' ] : '',
		__DIR__ . '/..',
		array( 'include.php', 'file1.php', 'file2.php', 'file3.php' )
	);
	if( $file === null ) {

		echo "ERROR: File not found!";
		exit;
	}
}

?>
