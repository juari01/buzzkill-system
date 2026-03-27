<?php namespace customer;

	function payment_profile_default( $params ) {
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
    
        $customer_id = $params['customer_id'];
        $profile_id	 = $params['profile_id'];

//Set all null is_default on customer_payment_profile
        $all_null_query = <<<SQL
UPDATE customer_payment_profile 
   SET is_default = null
 WHERE customer_id = :null_customer_id
SQL;

        $all_null_stmt = \DB::dbh()->prepare( $all_null_query );
        $all_null_stmt ->execute([
            ':null_customer_id' => $customer_id
        ]);

//Then set default customer_payment_profile      
        $update_payment_query = <<<SQL
UPDATE customer_payment_profile 
   SET is_default = '1'
 WHERE customer_id = :customer_id
   AND adn_paymentprofileid = :profile_id
SQL;
        $update_payment_stmt = \DB::dbh()->prepare( $update_payment_query );
        $update_payment_stmt ->execute([
            ':customer_id' => $customer_id,
            ':profile_id'  => $profile_id		
        ]);

	    return \JSONRPC::build_result( TRUE, 'Update Payment Profile Default');
    }
		
?>