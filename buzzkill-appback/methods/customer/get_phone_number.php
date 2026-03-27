<?php namespace customer;

	function get_phone_number( $params ) {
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
			$wheres[]                    = ' `xref_phone_customer`.customer_id = :customer_id';
			$bind_params[':customer_id'] = [
				'value' => $params['customer_id'],
				'type'  => \PDO::PARAM_INT
			];
		}

		if ( !empty( $params['phone_id'] )) {
			$wheres[]                    = ' `phone_numbers`.phone_id = :phone_id';
			$bind_params[':phone_id'] = [
				'value' => $params['phone_id'],
				'type'  => \PDO::PARAM_INT
			];
		}
		
		
		$query_where = !empty( $wheres )          ? ' WHERE ' . implode( ' AND ', $wheres ) : '';
		$query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order']         : 'ORDER BY `phone_numbers`.is_sms_authorized DESC';
		
		$phone_query = <<<SQL
SELECT `phone_numbers`.phone_id,  `phone_numbers`.phone_number, `phone_numbers`.type_id,`phone_numbers`.is_sms_authorized , `phone_type`.name as `type`
	  FROM `phone_numbers`
INNER JOIN `xref_phone_customer`
    	ON `xref_phone_customer`.phone_id = `phone_numbers`.phone_id
LEFT JOIN `phone_type`
		ON `phone_type`.`type_id` = `phone_numbers`.`type_id`
		$query_where
		$query_order
	  			 
SQL;

		$phone_stmt = \DB::dbh()->prepare( $phone_query );

		\DB::bind_params( $phone_stmt, $bind_params );

		$phone_stmt->execute();

		$phone_rows = $phone_stmt->fetchAll( \PDO::FETCH_ASSOC );

		return \JSONRPC::build_result( TRUE, 'List phone', $phone_rows );
		

	}

?>
