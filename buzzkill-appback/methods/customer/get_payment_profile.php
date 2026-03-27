<?php namespace customer;

	function get_payment_profile( $params ) {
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

		$bind_params = [];

		if ( !empty( $params['customer_id'] )) {
			$wheres[]                    = 'customer_id = :customer_id';
			$bind_params[':customer_id'] = [
				'value' => $params['customer_id'],
				'type'  => \PDO::PARAM_INT
			];
		}

		if ( !empty( $params['payment_id'] )) {
			$wheres[]                   = 'adn_paymentprofileid = :payment_id';
			$bind_params[':payment_id'] = [
				'value' => $params['payment_id'],
				'type'  => \PDO::PARAM_INT
			];
		} 

		$query_where = !empty( $wheres ) ? ' WHERE ' . implode( ' AND ', $wheres )  : '';
		$query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order'] : 'ORDER BY is_default DESC';
		
		$payment_profile_query = <<<SQL
SElECT * 
  FROM customer_payment_profile
  		$query_where
		$query_order			 
SQL;

		$profile_stmt = \DB::dbh()->prepare( $payment_profile_query );
		\DB::bind_params( $profile_stmt, $bind_params );
        $profile_stmt ->execute();

		$profile_rows = $profile_stmt->fetchAll( \PDO::FETCH_ASSOC );

		return \JSONRPC::build_result( TRUE, 'Get Payment Profile', $profile_rows );
		

	}

?>
