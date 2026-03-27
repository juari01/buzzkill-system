<?php namespace admin\subscription;

	function get_service( $params ) {
	/**
	 * Get
	 * Retrieve a list of services.
	 * 
	 * @param string  api_token    - The token used to authenticate the JSON-RPC client.
	 * @param int     service_id   - Selected service ID
	 * @param int     active       - 1 - Active | 0 - Inactive
	 * @param string  order        - comma-separated list of columns with sorting order
	 * @param string  hash         - The hash for the user accessing this method.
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

	// Verify admin access
		if ( !\User::security_check( $user_id, 'admin' )) {
			return \JSONRPC::build_result( FALSE, 'not_authorized' );
		}

	// Assemble WHERE clause
		$bind_params = [];

        if ( $params['subscription_id'] ) {
			$service_query = <<<SQL
  SELECT *,
         (
           SELECT COUNT( xref_service_subscription.created )
             FROM xref_service_subscription
            WHERE xref_service_subscription.subscription_id = :subscription_id
              AND xref_service_subscription.service_id = service.service_id
         ) AS enabled
    FROM service
   ORDER BY name
SQL;
		} else {

		$service_query = <<<SQL
  SELECT *
    FROM `service` ORDER BY name ASC
SQL;
        }
		$service_stmt = \DB::dbh()->prepare( $service_query );
                      
        if ( $params['subscription_id'] ) {
			$service_stmt->bindParam( ':subscription_id', $params['subscription_id'], \PDO::PARAM_INT );
		}

		\DB::bind_params( $service_stmt, $bind_params );

		$service_stmt->execute();

		$service_rows = $service_stmt->fetchAll( \PDO::FETCH_ASSOC );

		return \JSONRPC::build_result( TRUE, 'service', $service_rows );
		
		
	}

?>
