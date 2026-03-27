<?php namespace customer;

	function save_email( $params ) {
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

		
	$email	 	   = $params['email'];
	$primary	   = $params['primary'];
	$customer_id   = $params['customer_id'];
	$cust_email_id = $params['email_id'];


	$check_primary_email = <<<SQL
  SELECT * 
  	FROM `xref_email_customer` 
	where customer_id = :check_primary_id
SQL;

	$primary_email_stmt = \DB::dbh()->prepare( $check_primary_email );
	$primary_email_stmt ->execute( array(
		':check_primary_id'  => $customer_id	
		));


	if ( $primary !== '0' ) {

		foreach ( $primary_email_stmt->fetchAll( \PDO::FETCH_ASSOC ) as $primary_row ) {
			$email_id = $primary_row['email_id'];
		
		$update_primary_email = <<<SQL
   UPDATE email_addresses
	  SET `primary` = 0
     WHERE email_id = :email_id_zero
SQL;

		$update_primary_stmt = \DB::dbh()->prepare( $update_primary_email );
		$update_primary_stmt->bindParam( ':email_id_zero',$email_id,\PDO::PARAM_INT );
		$update_primary_stmt ->execute();
		
		}


	}


	if ( $cust_email_id !== '0' ) {

		$update_note_query = <<<SQL
  UPDATE email_addresses
	 SET email = :email ,
	   `primary` = :primary_email
     WHERE email_id = :email_id
SQL;
		$update_stmt = \DB::dbh()->prepare( $update_note_query );
		$update_stmt ->execute( array(
			':email_id' => $cust_email_id,
			':email'    => $email,	
			':primary_email'  => $primary	
			));
 	} 

	else  {

		$insert_note_query = <<<SQL
  INSERT INTO email_addresses
	 SET email = :email,
	   `primary` = :insert_primary_email
SQL;
	$insert_stmt = \DB::dbh()->prepare( $insert_note_query );
	$insert_stmt ->execute( array(
			':email'    	 		 => $email,
			':insert_primary_email'  => $primary	
		));

	$get_last_id_query = <<<SQL
	SELECT LAST_INSERT_ID() as last_email_id
SQL;

	$last_insert_id_stmt = \DB::dbh()->prepare($get_last_id_query);
	$last_insert_id_stmt->execute();
	$last_insert_id_row = $last_insert_id_stmt->fetch(\PDO::FETCH_ASSOC);
	$last_id_row = $last_insert_id_row['last_email_id'];


	$insert_email_xref = <<<SQL
  INSERT INTO xref_email_customer
	 SET email_id 	 = :email_id,
		 customer_id = :customer_id
SQL;

	$last_insert_note_stmt = \DB::dbh()->prepare($insert_email_xref);

	$last_insert_note_stmt ->execute( array(
		':email_id'     => $last_id_row,
		':customer_id'  => $customer_id
	));
		
	}

	return \JSONRPC::build_result( TRUE, 'save email');
	}
		
?>