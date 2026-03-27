<?php namespace customer;

	function save_flagnotes( $params ) {
	/**
	 * Insert new property.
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
    
		$flagnotes	 = $params['flag_note'];
		$customer_id = $params['customer_id'];

		$update_flagnotes_query = <<<SQL
  UPDATE customer
	 SET flag_note   = :flag_notes
   WHERE customer_id = :customer_id
SQL;
		$update_flagnotes_stmt = \DB::dbh()->prepare( $update_flagnotes_query );
		$update_flagnotes_stmt ->execute([
            ':flag_notes'  => $flagnotes,
			':customer_id' => $customer_id		
		]);

		
		return \JSONRPC::build_result( TRUE, 'save flag notes');
	
}
		
?>