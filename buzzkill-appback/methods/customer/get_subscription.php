<?php namespace customer;

	function get_subscription( $params ) {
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
			$wheres[]                    = ' `xref_customer_subscription`.customer_id = :customer_id';
			$bind_params[':customer_id'] = [
				'value' => $params['customer_id'],
				'type'  => \PDO::PARAM_INT
			];
		}

		if ( !empty( $params['subscription_id'] )) {
			$wheres[]                    = ' `xref_customer_subscription`.subscription_id = :subscription_id';
			$bind_params[':subscription_id'] = [
				'value' => $params['subscription_id'],
				'type'  => \PDO::PARAM_INT
			];
		}
		
		
		$query_where = !empty( $wheres )          ? ' WHERE ' . implode( ' AND ', $wheres ) : '';
		$query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order']         : 'ORDER BY `subscription`.name';
	
//Day query
		$subscription_query_d = <<<SQL
 	SELECT `xref_customer_subscription`.property_id,`property`.name AS `property_name`, `xref_customer_subscription`.customer_id, `xref_customer_subscription`.subscription_id, `subscription`.name,`subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.start_day, `xref_customer_subscription`.end_day, `xref_customer_subscription`.start_date, `xref_customer_subscription`.end_date,`xref_customer_subscription`.start_month,`xref_customer_subscription`.end_month,`xref_customer_subscription`.active 
 	  FROM `xref_customer_subscription` 
 LEFT JOIN `subscription` 
        ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id	
 LEFT JOIN `property`
		ON `property`.`property_id` = `xref_customer_subscription`.property_id
	 WHERE `subscription`.unit = "d"
	   AND `xref_customer_subscription`.customer_id	 = :d_customer_id		 
SQL;

		$subscription_stmt_d = \DB::dbh()->prepare( $subscription_query_d );
		$subscription_stmt_d ->execute([	
			':d_customer_id' => $params['customer_id']
		]);
		
		$data = array();
		$data['subscription_rows_d'] = $subscription_stmt_d->fetchAll( \PDO::FETCH_ASSOC );

//Week query
$subscription_query_w = <<<SQL
SELECT `xref_customer_subscription`.property_id,`property`.name AS `property_name`, `xref_customer_subscription`.customer_id, `xref_customer_subscription`.subscription_id, `subscription`.name,`subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.start_day, `xref_customer_subscription`.end_day, `xref_customer_subscription`.start_date, `xref_customer_subscription`.end_date,`xref_customer_subscription`.start_month,`xref_customer_subscription`.end_month,`xref_customer_subscription`.active 
 	  FROM `xref_customer_subscription` 
 LEFT JOIN `subscription` 
        ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id	
 LEFT JOIN `property`
		ON `property`.`property_id` = `xref_customer_subscription`.property_id
	 WHERE `subscription`.unit = "w"
	   AND `xref_customer_subscription`.customer_id	 = :w_customer_id			 
SQL;

   $subscription_stmt_w = \DB::dbh()->prepare( $subscription_query_w );
   $subscription_stmt_w ->execute([	
	':w_customer_id' => $params['customer_id']
   ]);

   $data['subscription_rows_w'] = $subscription_stmt_w->fetchAll( \PDO::FETCH_ASSOC );

//Month query
$subscription_query_m = <<<SQL
SELECT `xref_customer_subscription`.property_id,`property`.name AS `property_name`, `xref_customer_subscription`.customer_id, `xref_customer_subscription`.subscription_id, `subscription`.name,`subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.start_day, `xref_customer_subscription`.end_day, `xref_customer_subscription`.start_date, `xref_customer_subscription`.end_date,`xref_customer_subscription`.start_month,`xref_customer_subscription`.end_month,`xref_customer_subscription`.active 
 	  FROM `xref_customer_subscription` 
 LEFT JOIN `subscription` 
        ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id	
 LEFT JOIN `property`
		ON `property`.`property_id` = `xref_customer_subscription`.property_id
	 WHERE `subscription`.unit = "m"
	   AND `xref_customer_subscription`.customer_id	 = :m_customer_id
SQL;

   $subscription_stmt_m = \DB::dbh()->prepare( $subscription_query_m );
   $subscription_stmt_m ->execute([	
	':m_customer_id' => $params['customer_id']
   ]);

   $data['subscription_rows_m'] = $subscription_stmt_m->fetchAll( \PDO::FETCH_ASSOC );

//Year query
$subscription_query_y = <<<SQL
SELECT `xref_customer_subscription`.property_id,`property`.name AS `property_name`, `xref_customer_subscription`.customer_id, `xref_customer_subscription`.subscription_id, `subscription`.name,`subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.start_day, `xref_customer_subscription`.end_day, `xref_customer_subscription`.start_date, `xref_customer_subscription`.end_date,`xref_customer_subscription`.start_month,`xref_customer_subscription`.end_month,`xref_customer_subscription`.active 
 	  FROM `xref_customer_subscription` 
 LEFT JOIN `subscription` 
        ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id	
 LEFT JOIN `property`
		ON `property`.`property_id` = `xref_customer_subscription`.property_id
	 WHERE `subscription`.unit = "y"
	   AND `xref_customer_subscription`.customer_id	 = :y_customer_id			 
SQL;

   $subscription_stmt_y = \DB::dbh()->prepare( $subscription_query_y );
   $subscription_stmt_y ->execute([	
	':y_customer_id' => $params['customer_id']
   ]);

   $data['subscription_rows_y'] = $subscription_stmt_y->fetchAll( \PDO::FETCH_ASSOC );


//Edit xref_subscription query
$subscription_query_e = <<<SQL
SELECT `xref_customer_subscription`.property_id, `xref_customer_subscription`.customer_id, `xref_customer_subscription`.subscription_id, `subscription`.name,`subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.start_day, `xref_customer_subscription`.end_day, `xref_customer_subscription`.start_date, `xref_customer_subscription`.end_date,`xref_customer_subscription`.start_month,`xref_customer_subscription`.end_month,`xref_customer_subscription`.active 
  FROM `xref_customer_subscription` 
LEFT JOIN `subscription` 
   ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id			 
   $query_where
SQL;

   $subscription_stmt_e = \DB::dbh()->prepare( $subscription_query_e );
   \DB::bind_params( $subscription_stmt_e, $bind_params );
   $subscription_stmt_e->execute();

   $data['subscription_rows_e'] = $subscription_stmt_e->fetch( \PDO::FETCH_ASSOC );
 
   return \JSONRPC::build_result( TRUE, 'Subscription', $data );
		
	}

?>
