<?php namespace customer;

	function save_customer_subscription( $params ) {
	/**
	 * Insert new email.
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


    $unit = $params['d_w_m_y'];	
    $customer_id = $params['customer_id'];	
    $property_id = $params['property_id'];	
	$subscription_id = $params['subscription_id'];
	$xref_subscription_id = $params['xref_subscription_id'];
    
    $start_day = $params['start_day'];
    $end_day = $params['end_day'];

    $start_date = $params['start_date'];
    $end_date = $params['end_date'];

    $start_month = $params['start_month'];
    $end_month = $params['end_month'];

	if ( $start_day == '' ) {
		 $start_day = NULL;
	}
	if ( $end_day == '' ) {
		 $end_day = NULL;
	}
	if ( $start_date == '' ) {
		 $start_date = NULL;
	}
	if ( $end_date == '' ) {
		 $end_date = NULL;
	}
	if ( $start_month == '' ) {
		 $start_month = NULL;
	}
	if ( $end_month == '' ) {
		 $end_month = NULL;
	}

    $price = $params['price'];
	$active = $params['active'];


	if ( $xref_subscription_id !== '0' ) {
		
    $insert_subscription_query = <<<SQL
UPDATE xref_customer_subscription
   SET `active` = :active ,
		`customer_id` = :customer_id,
		`property_id` = :property_id,
		`subscription_id` = :subscription_id,
		`price` = :price,
		`unit` = :unit,
		`start_day` = :start_day, 	
		`end_day` = :end_day,
		`start_date` = :start_date, 	
		`end_date` = :end_date,
		`start_month` = :start_month, 	
		`end_month` = :end_month	 
  WHERE `customer_id` = :customer_id
    AND `subscription_id` = :xref_subscription_id
SQL;

	$insert_stmt = \DB::dbh()->prepare( $insert_subscription_query );
	$insert_stmt ->execute( array(
	':active' => $active,	
	':customer_id' => $customer_id,
	':property_id' => $property_id,
	':subscription_id' => $subscription_id,	
	':xref_subscription_id' => $xref_subscription_id,	
	':price' => $price,
	':unit' => $unit,
	':start_day' => $start_day,
	':end_day' => $end_day,
	':start_date' => $start_date,
	':end_date' => $end_date,
	':start_month' => $start_month,
	':end_month' => $end_month
	));

	} else {

//CHECK IF CUSTOMER HAS ALREADY SUBSCRIPTION
	$subscription_exist_query = <<<SQL
SELECT * 
FROM `xref_customer_subscription` 
WHERE customer_id = :exist_customer_id AND subscription_id = :exist_subscription_id
SQL;

	$subscription_exist_stmt = \DB::dbh()->prepare( $subscription_exist_query );
	$subscription_exist_stmt ->execute([	
		':exist_customer_id' => $customer_id,
		':exist_subscription_id' => $subscription_id
	]);

	$exist_count = $subscription_exist_stmt->rowCount();


	if ( $exist_count > 0) {
//IF EXIST
		return \JSONRPC::build_result( FALSE, 'Subscription already exist!' );
	} else {
		
//INSERT SUBSCRIPTION
	$insert_subscription_query = <<<SQL
INSERT INTO xref_customer_subscription
	SET `active` = :active ,
		`customer_id` = :customer_id,
		`property_id` = :property_id,
		`subscription_id` = :subscription_id,
		`price` = :price,
		`unit` = :unit,
		`start_day` = :start_day, 	
		`end_day` = :end_day,
		`start_date` = :start_date, 	
		`end_date` = :end_date,
		`start_month` = :start_month, 	
		`end_month` = :end_month	  
SQL;

	$insert_stmt = \DB::dbh()->prepare( $insert_subscription_query );
	$insert_stmt ->execute( array(
		':active' => $active,	
		':customer_id' => $customer_id,
		':property_id' => $property_id,
		':subscription_id' => $subscription_id,	
		':price' => $price,
		':unit' => $unit,
		':start_day' => $start_day,
		':end_day' => $end_day,
		':start_date' => $start_date,
		':end_date' => $end_date,
		':start_month' => $start_month,
		':end_month' => $end_month
		));
		
	}
	}

	return \JSONRPC::build_result( TRUE, 'save subscription');
	}
		
?>