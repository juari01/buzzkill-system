<?php namespace customer;

	function save_customer_payment( $params ) {
	/**
	 * Insert new property.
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

		
		$customer_id     = $params['customer_id'];
		$profile_id      = $params['profile_id'];
		$payment_id      = $params['payment_id'];
		$custmer_type    = $params['custmer_type'];
		$card_number     = $params['card_number'];
		$expiration_date = $params['expiration_date'];
		$card_expire 	 = $params['card_expire'];
		$adn_card_type 	 = $params['card_type'];


		if ( $payment_id ) {

			$adn_paymentprofileid = \ADN::adn_update_customer_payment_profile( $profile_id, $payment_id, $params  );

			if ( filter_var( $adn_paymentprofileid , FILTER_VALIDATE_INT) === false ) {
				return \JSONRPC::build_result( false, $adn_paymentprofileid);
			} else {

				$card_first_four = substr( $card_number, 0,4);
				$card_last_four  = substr( $card_number, -4 );

				$update_card_type = "";
// Update customer payment profile if credit card didn't change
				if( preg_match("/[a-z]/i", $card_first_four)){
					$update_card_type = $adn_card_type; 
				} else {
					$update_card_type = \ADN::card_type( $card_number ); 
				}

				if ( $expiration_date == "XXXX" ) {
					$expire = $card_expire;
				} else {
					$expire = $expiration_date;
				}

				$update_customer_payment_profile_query = <<<SQL
  UPDATE customer_payment_profile
	 SET type = :custmer_type,
		last_four = :last_four,
		   expire = :card_expire,
		card_type = :card_type
	WHERE adn_paymentprofileid = :adn_paymentprofileid
SQL;
				$insert_stmt = \DB::dbh()->prepare( $update_customer_payment_profile_query );
				$insert_stmt ->execute([		
					':custmer_type' 		=> $custmer_type,
					':last_four'    		=> $card_last_four,
					':card_expire'    		=> $expire,
					':card_type'        	=> $update_card_type,
					':adn_paymentprofileid' => $adn_paymentprofileid
				]);
						
			}

		} else {

			// Create customer payment profile
			$adn_paymentprofileid = \ADN::adn_create_customer_payment_profile( $profile_id, $params  );

			if ( filter_var( $adn_paymentprofileid , FILTER_VALIDATE_INT) === false ) {
				return \JSONRPC::build_result( false, $adn_paymentprofileid);
			} else {

				$card_last_four = substr( $card_number, -4 );
				$card_type = \ADN::card_type( $card_number );

				$insert_customer_payment_profile_query = <<<SQL
  INSERT INTO customer_payment_profile
	 SET customer_id = :customer_id,
	 	 		type = :custmer_type,
		   last_four = :last_four,
		   	  expire = :expire,
		   card_type = :card_type,
adn_paymentprofileid = :adn_paymentprofileid
SQL;
				$insert_stmt = \DB::dbh()->prepare( $insert_customer_payment_profile_query );
				$insert_stmt ->execute([
					':customer_id'  		=> $customer_id,
					':custmer_type' 		=> $custmer_type,
					':last_four'    		=> $card_last_four,
					':expire'       		=> $expiration_date,
					':card_type'       		=> $card_type,
					':adn_paymentprofileid' => $adn_paymentprofileid
				]);
			}
	}

	return \JSONRPC::build_result( TRUE, 'save profile');
	}
		
?>