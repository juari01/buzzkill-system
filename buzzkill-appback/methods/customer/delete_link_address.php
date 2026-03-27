<?php namespace customer;

	function delete_link_address( $params ) {
	/**
	 * Retrieve a list of users.
	 * 
	 * @param string  api_token  - The token used to authenticate the JSON-RPC client.
	 * @param int     user_id    - User ID
	 * @param int     region_id  - Region ID
	 * @param int     active     - 1 - Active | 0 - Inactive
	 * @param string  order      - comma-separated list of columns with sorting order
	 * @param string  hash       - The hash for the user accessing this method.
	 *
	 * @return array build_result()
	 */

	// Atlas class autoloader
		require( \env::$paths['methods'] . '/../autoloader_atlas.php' );

	// Load application configuration
		$config = new \Atlas\Config( file_get_contents( \env::$paths['methods']. '/../config.ini' ));

	// Application class autoloader
		require( $config->get( 'paths\autoloader' ));

	// Verify authorized API Token
		if ( empty( $params['api_token'] )) {
			return \JSONRPC::build_result( FALSE, 'api_token_missing' );
		}

		if ( !\JSONRPC::check_api_token( $params['api_token'] )) {
			return \JSONRPC::build_result( FALSE, "api_token_failure: {$params['api_token']}" );
		}

	// Verify hash
		$user_id = \User::verify_hash( $params['hash'] );
		if ( empty( $user_id )) {
			return \JSONRPC::build_result( FALSE, 'invalid_hash' );
		}

		\JSONRPC::audit_log( $user_id, __NAMESPACE__ . '\\' . __FUNCTION__, json_encode( $params ));

	// Assemble WHERE clause

	$customer_id = $params['xref_customer_id'];
	$address_id    = $params['xref_address_id'];

$del_xref_address_query = <<<SQL
DELETE
FROM `xref_address_customer`
WHERE customer_id = :customer_id
AND address_id = :address_id
SQL;

	$del_xref_address_stmt = \DB::dbh()->prepare( $del_xref_address_query );
	$del_xref_address_stmt ->execute( array(
		':customer_id' => $customer_id,
		':address_id'    => $address_id
	));

$del_link_address_query = <<<SQL
DELETE
FROM `customer_address`
WHERE address_id = :address_id
SQL;

	$del_link_address_stmt = \DB::dbh()->prepare( $del_link_address_query );
	$del_link_address_stmt ->execute( array(
		':address_id'    => $address_id
	));
		
    return \JSONRPC::build_result( TRUE, 'xref_address_customer');

	}
?>
