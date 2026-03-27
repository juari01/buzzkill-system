<?php namespace customer;

	function save_zone( $params ) {
	/**
	 * Insert new customer zone.
	 *
	 * @param string  api_token - The token used to authenticate the JSON-RPC client.
	 * @param array   values    - Array of field values
	 * @param array   where     - Array of where values
	 * @param string  hash      - The hash for the user accessing this method.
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

		if ( !\JSONRPC::check_api_token( $params['api_token'] ) ) {
			return \JSONRPC::build_result( FALSE, "api_token_failure: {$params['api_token']}" );
		}

	// Verify user hash
		$user_id = \User::verify_hash( $params['hash'] );
		if ( empty( $user_id )) {
			return \JSONRPC::build_result( FALSE, 'invalid_hash' );
		}

		\JSONRPC::audit_log( $user_id, __NAMESPACE__ . '\\' . __FUNCTION__, json_encode( $params ));

	// Verify admin access
		if ( !\User::security_check( $user_id, 'admin' )) {
			return \JSONRPC::build_result( FALSE, 'not_authorized' );
		}
    
    $customer_id = $params['customer_id'];
	$zone_id = $params['zone_id'];

	if ( $zone_id == 0 ) {
        $zone_id = NULL;
    }
	
		$update_customer_query = <<<SQL
  UPDATE customer
	 SET zone_id     = :zone_id
   WHERE customer_id = :customer_id_zone
SQL;
		$update_customer_stmt = \DB::dbh()->prepare( $update_customer_query );
		$update_customer_stmt ->execute( array(
            ':zone_id'          => $zone_id,
			':customer_id_zone' => $customer_id		
			));

		
	return \JSONRPC::build_result( TRUE, 'save zone');
	
}
		
?>