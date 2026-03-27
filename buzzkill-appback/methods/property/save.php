<?php namespace property;

	function save( $params ) {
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

		$customer_id = isset( $params['values']['cus_customer_id'] ) ? $params['values']['cus_customer_id'] : 0;
	
		// Specify the criteria
		$criteria = [
			'allowed_insert'  => [
				'name',
				'address1',
				'address2',
				'city',
				'state_id',
				'zip'
			],
			'allowed_update'  => [
				'name',
				'address1',
				'address2',
				'city',
				'state_id',
				'zip'
				
			],
			'required_insert' => [
				'name' 	   => 'Missing Name',
				'address1' => 'Missing address1',
				'city'     => 'Missing city',
				'state_id' => 'Missing state',
				'zip'      => 'Missing zip'
				
			],
			'required_update' => [
				'name' 	   => 'Missing Name',
				'address1' => 'Missing address1',
				'city'     => 'Missing city',
				'state_id' => 'Missing state',
				'zip'      => 'Missing zip'
	
				
			]
		];

	// Validate submitted data
		$check_criteria = \Validate::verify_criteria( $criteria, $params, TRUE );
		
		if ( $check_criteria == 'verified' ) {

			try {
				\DB::dbh()->beginTransaction();

				$property_id = \DB::save_to_db( 'property', $params );

				\DB::dbh()->commit();

		if ( $customer_id ) {

		$add_link_customer_query = <<<SQL
  INSERT INTO xref_customer_property
	 SET customer_id   = :customer_id,
		property_id	   = :property_id
SQL;

		$add_link_customer_stmt = \DB::dbh()->prepare( $add_link_customer_query );
		$add_link_customer_stmt->bindParam( ':customer_id',$customer_id,\PDO::PARAM_INT );
		$add_link_customer_stmt->bindParam( ':property_id',$property_id,\PDO::PARAM_INT );
		$add_link_customer_stmt->execute();
		
	};

		return \JSONRPC::build_result( TRUE, 'save_success', [ 'property_id' => $property_id , 'customer_id' => $customer_id ] );
			
			
			} catch ( Exception $e ) {

				\DB::dbh()->rollback();

				return \JSONRPC::build_result( FALSE, 'save_failed' );
			}
		}

		return \JSONRPC::build_result( FALSE, $check_criteria );

	}
	
?>
