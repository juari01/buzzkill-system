<?php namespace job;

	function get( $params ) {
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

		// User job_management permission
		if ( \User::security_check( $user_id, 'job_management' ) || \User::security_check( $user_id, 'admin' )) {
			$job_management = true;
		} else {
			$job_management = false;
		}
		if ( \User::security_check( $user_id, 'technician' ) || \User::security_check( $user_id, 'admin' )) {
			$technician = true;
		} else {
			$technician = false;
		}

		// Assemble WHERE clause
		$bind_params = [];
		$wheres      = [];
		$wheres[]    = 'is_deleted = 0';

		// Overdue
		if (  $params['selected_job']  == 2 ) {
			$wheres[]    = 'complete IS NULL';
			$wheres[]    = 'CURRENT_DATE() >= start_datetime  AND CURRENT_DATE() >= end_datetime';
		}
		// Due
		if (  $params['selected_job'] == 3 ) {
			$wheres[]    = 'complete IS NULL';
   			$wheres[]    = 'CURRENT_DATE() >= start_datetime  AND CURRENT_DATE() <= end_datetime';
		}
		// Assigned
		if ( $params['selected_job']  == 4 ) {
			$wheres[]    = 'complete IS NULL';
    		$wheres[]    = 'assigneduser_id > 0';
		}

		if ( !empty( $params['job_id'] )) {
			$wheres[]                    = 'job_id  = :job_id';
			$bind_params[':job_id'] = [
				'value' => $params['job_id'],
				'type'  => \PDO::PARAM_INT
			];
		}
		
		if ( isset( $params['search'] )) {
			$wheres[]               = '( customer.first_name LIKE :search OR customer.last_name LIKE :search OR property.name LIKE :search OR service.name LIKE :search )';
			$bind_params[':search'] = array(
				'value' => "%{$params['search']}%",
				'type'  => \PDO::PARAM_STR
			);
		}
		
		if ( !empty( $params['limit'] )) {
			$query_limit           = 'LIMIT :offset, :limit';
			$bind_params[':limit'] = array(
				'value' => (int)$params['limit'],
				'type'  => \PDO::PARAM_INT
			);
			if ( !empty( $params['offset'] )) {
				$bind_params[':offset'] = array(
					'value' => (int)$params['offset'],
					'type'  => \PDO::PARAM_INT
				);
			} else {
				$bind_params[':offset'] = array(
					'value' => 0,
					'type'  => \PDO::PARAM_INT
				);
			}
		} else {
			$query_limit = "";
		}
		
		$query_where = !empty( $wheres )          ? ' WHERE ' . implode( ' AND ', $wheres ) : '';
		$query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order']         : 'ORDER BY customer.first_name ASC';
		
		if ( isset( $params['select'] )) {
			$select = $params['select'];
		} else {
			$select = '*';
		}

		$job_query = <<<SQL
	SELECT `job`.job_id,`job`.customer_id,`user`.user_id,`user`.first_name AS user_fname,`user`.last_name AS user_lname,`user`.license_number, `customer`.first_name, `customer`.last_name,`job`.property_id,`property`.name AS property_name, `job`.service_id,`service`.name AS service_name,
		   `job`.price,`job`.start_datetime,`job`.end_datetime, `job`.complete, `job`.payment_profile_id, `customer_payment_profile`.adn_paymentprofileid, `customer_payment_profile`.card_type, `customer_payment_profile`.last_four, `customer_payment_profile`.expire
      FROM job 
 LEFT JOIN `customer` 
    	ON `customer`.customer_id = `job`.customer_id 
 LEFT JOIN `property` 
    	ON `property`.property_id = `job`.property_id 
 LEFT JOIN `service` 
    	ON `service`.service_id = `job`.service_id
 LEFT JOIN `user` 
    	ON `user`.user_id = `job`.assigneduser_id
LEFT JOIN `customer_payment_profile`
		ON `customer_payment_profile`.profile_id = `job`.payment_profile_id
         $query_where
		 $query_order
		 $query_limit
SQL;

	
		$job_stmt = \DB::dbh()->prepare( $job_query );

		\DB::bind_params( $job_stmt, $bind_params );

		$job_stmt->execute();
	
		$data = [];
		foreach ( $job_stmt->fetchAll( \PDO::FETCH_ASSOC ) as $i => $job_row ) {
			$data[ $i ] = $job_row;
		}

//Get open job chemicals	
		if ( !empty( $params['job_id'] )) {

			$chemical_query 	  = <<<SQL
    SELECT `xref_job_chemical`.job_id, `chemical`.chemical_id, `chemical`.name, `chemical`.active, `xref_job_chemical`.quantity
      FROM chemical
INNER JOIN  xref_job_chemical
 		ON `xref_job_chemical`.chemical_id = `chemical`.chemical_id
	 WHERE `xref_job_chemical`.job_id = :chemical_job_id
       AND  `chemical`.active = 1
SQL;

			$chemical_query_stmt = \DB::dbh()->prepare( $chemical_query );
			$chemical_query_stmt ->execute([
				':chemical_job_id'   => $params['job_id']
			]);

			$chemical_rows = $chemical_query_stmt->fetchAll( \PDO::FETCH_ASSOC );
		}

//Get open job phone number
		if ( !empty( $params['job_id'] )) {
			
			$open_job_customer_id =  isset( $data[ $i ]['customer_id']  ) ? $data[ $i ]['customer_id']  : '';
			$open_job_phone_query = <<<SQL
	SELECT `phone_numbers`.phone_id,  `phone_numbers`.phone_number, `phone_numbers`.type_id,`phone_numbers`.is_sms_authorized , `phone_type`.name as `type`
	  FROM `phone_numbers`
INNER JOIN `xref_phone_customer`
		ON `xref_phone_customer`.phone_id = `phone_numbers`.phone_id
 LEFT JOIN `phone_type`
		ON `phone_type`.`type_id` = `phone_numbers`.`type_id`
	 WHERE `xref_phone_customer`.customer_id = :phone_customer_id
SQL;
		
			$open_job_phone_stmt = \DB::dbh()->prepare( $open_job_phone_query );
			$open_job_phone_stmt ->execute([
				':phone_customer_id'   => $open_job_customer_id
			]);
			$phone_rows = $open_job_phone_stmt->fetchAll( \PDO::FETCH_ASSOC );	

		}

//Get open job email
		if ( !empty( $params['job_id'] )) {	

			$open_job_email_query = <<<SQL
	SELECT `email_addresses`.email_id,  `email_addresses`.email , `email_addresses`.primary
	  FROM `email_addresses`
INNER JOIN `xref_email_customer`
    	ON `xref_email_customer`.email_id = `email_addresses`.email_id
	 WHERE `xref_email_customer`.customer_id = :email_customer_id
  ORDER BY `email_addresses`.primary DESC
SQL;

			$open_job_email_stmt = \DB::dbh()->prepare( $open_job_email_query );
			$open_job_email_stmt ->execute([
				':email_customer_id'   => $open_job_customer_id
			]);
			$email_rows = $open_job_email_stmt->fetchAll( \PDO::FETCH_ASSOC );	

		}

//Get property details
		if ( !empty( $params['job_id'] )) {	 

			$openjob_property_id = isset( $data[ $i ]['property_id']  ) ? $data[ $i ]['property_id']  : '';
			$active		 	     = 1;		

			$property_query = <<<SQL
	SELECT `property`.property_id, `property`.folder_id, `property`.name,`property`.address1,`property`.address2,`property`.city,`state`.state_id,`state`.state,`property`.zip,`property`.type_id
	  FROM `property`
	 INNER JOIN `state` 
			 ON `state`.state_id=`property`.state_id
		  WHERE `property`.property_id = :property_property_id
SQL;
			$property_stmt = \DB::dbh()->prepare( $property_query );
			$property_stmt ->execute([
				':property_property_id' => $openjob_property_id
			]);
			$property_rows = $property_stmt->fetchAll( \PDO::FETCH_ASSOC );			
			
		}

		if ( !empty( $params['count'] )) {
			if ( isset( $bind_params[':limit'] )) {
				unset( $bind_params[':limit'] );
			}
			if ( isset( $bind_params[':offset'] )) {
				unset( $bind_params[':offset'] );
			} 
					
			$job_count_query = <<<SQL
 SELECT `job`.job_id,`job`.customer_id, `customer`.first_name, `customer`.last_name,`job`.property_id,`property`.name AS property_name, `job`.service_id,`service`.name AS service_name ,`job`.price,`job`.start_datetime,`job`.end_datetime, `job`.complete, `job`.payment_profile_id, `customer_payment_profile`.adn_paymentprofileid
      FROM job 
 LEFT JOIN `customer` 
    	ON `customer`.customer_id = `job`.customer_id 
 LEFT JOIN `property` 
    	ON `property`.property_id = `job`.property_id 
 LEFT JOIN `service` 
    	ON `service`.service_id = `job`.service_id
 LEFT JOIN `customer_payment_profile`
		ON `customer_payment_profile`.profile_id = `job`.payment_profile_id
			$query_where
			$query_order
SQL;
			$job_count_stmt = \DB::dbh()->prepare( $job_count_query );
			\DB::bind_params( $job_count_stmt, $bind_params );
			$job_count_stmt->execute();
			
			$count = $job_count_stmt->rowCount();

			return \JSONRPC::build_result( TRUE, 'job', [
				'job' 		  	 => $data, 
				'countresult' 	 => $count, 
				'job_management' => $job_management, 
				'technician' 	 => $technician 
			]);
		}	
		else {
			return \JSONRPC::build_result( TRUE, 'job', [
				'job' 		  	    	=> $data,
				'job_customer_phone'	=> $phone_rows, 
				'job_customer_email'	=> $email_rows, 
				'job_property'			=> $property_rows,
				'job_chemical' 			=> $chemical_rows
			]);
	}
   			
	}


?>
