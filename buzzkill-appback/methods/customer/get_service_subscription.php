<?php namespace customer;

	function get_service_subscription( $params ) {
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
		
		$query_where = !empty( $wheres )          ? ' WHERE ' . implode( ' AND ', $wheres ) : '';
		$query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order']         : 'ORDER by `unit`';
		
		$subscription_query = <<<SQL
SELECT `subscription`.subscription_id,`service`.service_id , `service`.name as `service_name`, `subscription`.name as `subscription_name`, `subscription`.count, `subscription`.unit, `subscription`.price
      FROM `xref_service_subscription`
INNER JOIN `service` 
        ON  `service`.service_id = `xref_service_subscription`.service_id
INNER JOIN `subscription`
        ON `subscription`.subscription_id = `xref_service_subscription`.subscription_id
		GROUP BY `subscription`.subscription_id
		$query_where
		$query_order
	  			 
SQL;

		$subscription_stmt = \DB::dbh()->prepare( $subscription_query );

		\DB::bind_params( $subscription_stmt, $bind_params );

		$subscription_stmt->execute();

		$subscription_rows = $subscription_stmt->fetchAll( \PDO::FETCH_ASSOC );

		return \JSONRPC::build_result( TRUE, 'List Service Subscription', $subscription_rows );
		

	}

?>
