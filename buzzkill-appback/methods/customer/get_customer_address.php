<?php namespace customer;

	function get_customer_address( $params ) {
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
		$bind_params = [];

		if ( !empty( $params['customer_id'] )) {
			$wheres[]                    = ' `xref_address_customer`.customer_id = :customer_id';
			$bind_params[':customer_id'] = [
				'value' => $params['customer_id'],
				'type'  => \PDO::PARAM_INT
			];
		}

		if ( !empty( $params['address_id'] )) {
			$wheres[]                    = ' `customer_address`.address_id = :address_id';
			$bind_params[':address_id'] = [
				'value' => $params['address_id'],
				'type'  => \PDO::PARAM_INT
			];
		}
		
		
		$query_where = !empty( $wheres )          ? ' WHERE ' . implode( ' AND ', $wheres ) : '';
		$query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order']         : 'ORDER BY `customer_address`.type_id';
		
		$address_query = <<<SQL
    SELECT `customer_address`.address_id,`customer_address`.address1,`customer_address`.address2, `customer_address`.city,`customer_address`.state_id,`state`.state,`customer_address`.zip,`address_type`.type_id, `address_type`.name as `type`
      FROM customer_address
INNER JOIN xref_address_customer
 		 ON `xref_address_customer`.address_id = `customer_address`.address_id
 LEFT JOIN state
 		 ON `state`.state_id = `customer_address`.state_id  
 LEFT JOIN address_type
 		 ON `address_type`.type_id = `customer_address`.type_id
		$query_where
		$query_order
	  			 
SQL;

		$address_stmt = \DB::dbh()->prepare( $address_query );

		\DB::bind_params( $address_stmt, $bind_params );

		$address_stmt->execute();

		$address_rows = $address_stmt->fetchAll( \PDO::FETCH_ASSOC );

		return \JSONRPC::build_result( TRUE, 'List address', $address_rows );
		

	}

?>
