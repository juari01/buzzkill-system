<?php namespace customer;

	function save_phone_number( $params ) {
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


    $customer_id    = $params['customer_id'];	
	$phone_number   = $params['phone_number'];
	$type_id	    = $params['type_id'];
	$is_sms_isCheck = $params['is_sms_isCheck'];
    $cust_phone_id  = $params['phone_id'];

	if ( $cust_phone_id !== '0' ) {

		$update_note_query = <<<SQL
  UPDATE phone_numbers
	 SET `phone_number` = :phone_number ,
	    `type_id` = :type_id,
        `is_sms_authorized` = :is_sms_authorized
     WHERE phone_id = :phone_id
SQL;
		$update_stmt = \DB::dbh()->prepare( $update_note_query );
		$update_stmt ->execute( array(
			':phone_id' => $cust_phone_id,
			':phone_number' => $phone_number,	
			':type_id' => $type_id	,
			':is_sms_authorized' => $is_sms_isCheck	,
            
			));

 	} else  {

		$insert_phone_query = <<<SQL
  INSERT INTO phone_numbers
	  SET `phone_number` = :phone_number ,
	      `type_id` = :type_id,
          `is_sms_authorized` = :is_sms_authorized
SQL;
	$insert_stmt = \DB::dbh()->prepare( $insert_phone_query );
	$insert_stmt ->execute( array(
        ':phone_number' => $phone_number,	
        ':type_id' => $type_id	,
        ':is_sms_authorized' => $is_sms_isCheck	,	
		));

	$get_last_id_query = <<<SQL
	SELECT LAST_INSERT_ID() as last_phone_id
SQL;

	$last_insert_id_stmt = \DB::dbh()->prepare($get_last_id_query);
	$last_insert_id_stmt->execute();
	$last_insert_id_row = $last_insert_id_stmt->fetch(\PDO::FETCH_ASSOC);
	$last_id_row = $last_insert_id_row['last_phone_id'];


	$insert_email_xref = <<<SQL
  INSERT INTO xref_phone_customer
	 SET phone_id 	 = :phone_id,
		 customer_id = :customer_id
SQL;

	$last_insert_note_stmt = \DB::dbh()->prepare($insert_email_xref);

	$last_insert_note_stmt ->execute( array(
		':phone_id'     => $last_id_row,
		':customer_id'  => $customer_id
	));
		
	}

	return \JSONRPC::build_result( TRUE, 'save phone');
	}
		
?>