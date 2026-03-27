<?php namespace customer;

	function save_customer_address( $params ) {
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


   
	$address1       = $params['address1'];
	$address2       = $params['address2'];
	$city           = $params['city'];
	$state_id       = $params['state_id'];
	$zip            = $params['zip'];
	$type_id	    = $params['type_id'];
    $customer_id    = $params['customer_id'];	
    $address_id     = $params['address_id'];


	if ( $type_id !== '3') {

	$get_address_xref_query = <<<SQL
   SELECT address_id,customer_id
     FROM `xref_address_customer`
	WHERE customer_id = :xref_customer_id
SQL;
		$update_address_xref = \DB::dbh()->prepare( $get_address_xref_query );
		$update_address_xref ->execute( [
            ':xref_customer_id'  => $customer_id      
		]);

		$customer_address_row = $update_address_xref->fetchAll( \PDO::FETCH_ASSOC );

		foreach( $customer_address_row as $address_id_row ) { 

		$update_type_id_query = <<<SQL
 UPDATE customer_address
	SET `type_id`   = 3
  WHERE address_id = :address_id_xref
	AND type_id = :type_id_xref
SQL;

		$type_id_stmt = \DB::dbh()->prepare( $update_type_id_query );
		$type_id_stmt ->execute( array(
            ':address_id_xref' =>$address_id_row['address_id'],
            ':type_id_xref'    => $type_id            
		));

		}	
	}

	
	if (   $address_id  !== '0' ) {

		$update_address_query = <<<SQL
  UPDATE customer_address
     SET `address1`   = :address1,
	      `address2`  = :address2,
	      `city`      = :city,
	      `state_id`  = :state_id,
	      `zip`       = :zip,
	      `type_id`   = :type_id
     WHERE address_id = :address_id
SQL;
		$update_stmt = \DB::dbh()->prepare( $update_address_query );
		$update_stmt ->execute( array(
            ':address1'    => $address1,	
            ':address2'    => $address2,	
            ':city'        => $city,	
            ':state_id'    => $state_id,	
            ':zip'         => $zip	,
            ':type_id'     => $type_id,
            ':address_id'  => $address_id
            
			));

 	} else  {

		$get_address_query = <<<SQL
  INSERT INTO customer_address
	  SET `address1` = :address1 ,
	      `address2` = :address2,
	      `city`     = :city,
	      `state_id` = :state_id,
	      `zip`      = :zip,
	      `type_id`  = :type_id
SQL;
	$insert_stmt = \DB::dbh()->prepare( $get_address_query );
	$insert_stmt ->execute( array(
        ':address1'    => $address1,	
        ':address2'    => $address2,	
        ':city'        => $city,	
        ':state_id'    => $state_id,	
        ':zip'         => $zip	,
        ':type_id'     => $type_id
		));

	$get_last_id_query = <<<SQL
	SELECT LAST_INSERT_ID() as last_address_id
SQL;

	$last_insert_id_stmt = \DB::dbh()->prepare($get_last_id_query);
	$last_insert_id_stmt->execute();
	$last_insert_id_row = $last_insert_id_stmt->fetch(\PDO::FETCH_ASSOC);
	$last_id_row = $last_insert_id_row['last_address_id'];


	$insert_address_xref = <<<SQL
  INSERT INTO xref_address_customer
	 SET address_id  = :address_id,
		 customer_id = :customer_id
SQL;

	$last_insert_address_stmt = \DB::dbh()->prepare( $insert_address_xref );

	$last_insert_address_stmt ->execute( array(
		':address_id'   => $last_id_row,
		':customer_id'  => $customer_id
	));
		
	}

		return \JSONRPC::build_result( TRUE, 'save address');
	}
?>