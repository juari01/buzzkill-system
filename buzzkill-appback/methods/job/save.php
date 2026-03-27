<?php namespace job;

	function save( $params ) {
	/**
	 * Insert new job.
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
		
	$user_id = $params['user_id'];
	if( $user_id == '' ) {
		$user_id = NULL;
	} 
	$payment_id = $params['payment_id'];
	if( $payment_id == '' ) {
		$payment_id = NULL;
	} 

    $job_id      = $params['job_id'];	
    $customer_id = $params['customer_id'];	
    $property_id = $params['property_id'];	
    $service_id  = $params['service_id'];				
    $price       = $params['price'];	
    $start       = $params['start'];	
    $end         = $params['end'];	
    $complete    = $params['complete'] == 1 ? date("Y-m-d H:i:s") : null;	

	if ( $job_id != '' ) {
//UPDATE JOB	
    	$update_job_query = <<<SQL
UPDATE job
   SET  `customer_id` = :customer_id,
	 	`assigneduser_id`= :user_id,
		`property_id`= :property_id,
		`service_id` = :service_id,
		`price` = :price,
		`start_datetime` = :start,
		`end_datetime` = :end,
		`payment_profile_id` = :payment_id,
		`complete` = :complete
  WHERE `job_id` = :job_id
SQL;

		$update_stmt = \DB::dbh()->prepare( $update_job_query );
		$update_stmt ->execute([
		':job_id' 	   => $job_id,
		':user_id' 	   => $user_id,
		':customer_id' => $customer_id,
		':property_id' => $property_id,
		':service_id'  => $service_id,
		':payment_id'  => $payment_id,
		':price'       => $price,
		':start'       => $start,
		':end'         => $end,
		':complete'    => $complete
		]);

	} else {
//INSERT JOB
		$insert_job_query = <<<SQL
INSERT INTO job
    	SET `assigneduser_id`= :user_id,
			`customer_id` = :customer_id,
			`property_id`=:property_id,
			`service_id` = :service_id,
			`payment_profile_id` = :insert_payment_id,
			`price` = :price,
			`start_datetime` = :start,
			`end_datetime` = :end
SQL;

		$insert_stmt = \DB::dbh()->prepare( $insert_job_query );
		$insert_stmt ->execute([	
			':user_id' 	   => $user_id,
			':customer_id' => $customer_id,
			':property_id' => $property_id,
			':service_id'  => $service_id,
			':insert_payment_id' => $payment_id,
			':price'       => $price,
			':start'       => $start,
			':end'         => $end
		]);

//Get last inserted job id for job chemicals
		$get_last_job_id_query = <<<SQL
SELECT LAST_INSERT_ID() as last_job_id
SQL;
	
		$last_insert_id_stmt = \DB::dbh()->prepare( $get_last_job_id_query );
		$last_insert_id_stmt->execute();
		$last_insert_id_row = $last_insert_id_stmt->fetch(\PDO::FETCH_ASSOC);
		$last_job_id_row    = $last_insert_id_row['last_job_id'];

//Check service if has chemicals
		$service_chemical_query = <<<SQL
	SELECT `xref_service_chemical`.service_id, `chemical`.chemical_id, `chemical`.name, `chemical`.active, `xref_service_chemical`.quantity
      FROM chemical
INNER JOIN  xref_service_chemical
 		ON `xref_service_chemical`.chemical_id = `chemical`.chemical_id
     WHERE `xref_service_chemical`.service_id = :chemical_service_id
SQL;

		$service_chemical_stmt = \DB::dbh()->prepare( $service_chemical_query );
		$service_chemical_stmt->execute([
			':chemical_service_id' => $service_id
		]);

		$service_chemical_row = $service_chemical_stmt->fetchAll(\PDO::FETCH_ASSOC);
		
		if ( $service_chemical_row ) {
			
			foreach ( $service_chemical_row as $chemical ) {
				$chemical_id = $chemical['chemical_id'];
				$quantity    =  $chemical['quantity'];

				$insert_chemical_xref = <<<SQL
INSERT INTO xref_job_chemical
    	SET job_id  = :chemical_job_id,
        chemical_id = :chemical_id,
        quantity    = :quantity
SQL;

				$chemical_xref_stmt = \DB::dbh()->prepare( $insert_chemical_xref );
				$chemical_xref_stmt ->execute( [
				':chemical_job_id' => $last_job_id_row,
				':chemical_id'     => $chemical_id,
				':quantity'        => $quantity
				]);
			}
		}

	}

	return \JSONRPC::build_result( TRUE, 'save job');
	}
		
?>