<?php namespace admin\subscription;

	function save( $params ) {
	/**
	 * Insert new subscription.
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

		\JSONRPC::audit_log( $user_id, __NAMESPACE__ . '\\' . __FUNCTION__, json_encode( $params ) );

	// Verify admin access
		if ( !\User::security_check( $user_id, 'admin' )) {
			return \JSONRPC::build_result( FALSE, 'not_authorized' );
		}

	// Specify the criteria
		$criteria = [
			'allowed_insert'  => [
				'name',
				'count',
				'unit',
				'price'
			],
			'allowed_update'  => [
				'name',
				'count',
				'unit',
				'price'
			],
			'required_insert' => [
				'name'  => 'Missing Name',
				'count' => 'Missing Count',
				'unit' => 'Missing Unit'
			],
			'required_update' => [
				'name'  => 'Missing Name',
				'count' => 'Missing Count',
				'unit' => 'Missing Unit'
			]
		];

        // Check if there are service options
		$service_values = [];
		if ( !empty( $params['values']['service'] ) ) {
			$service_values = $params['values']['service'];
		}

	// Validate submitted data
		$check_criteria = \Validate::verify_criteria( $criteria, $params, TRUE );

		if ( $check_criteria == 'verified' ) {

		// Validate duplicate subscription
			$dupe_params = [
				'id'    => [ 'subscription_id' => ( isset( $params['where']['subscription_id'] ) ? $params['where']['subscription_id'] : 0 ) ],
				'field' => [ 'name'    => $params['values']['name'] ],
			];

			$dupe_count = \DB::check_duplicate( 'subscription', $dupe_params );

		// Return error and subscription if subscription has been used already
			if ( $dupe_count ) {
				return \JSONRPC::build_result( FALSE, 'subscription name has already been taken', $params['values']['name'] );
			}

		// Begin transaction and commit only if all queries succeed
			try {
				\DB::dbh()->beginTransaction();

			// Save info to database
				$subscription_id = \DB::save_to_db( 'subscription', $params );

            //Delete data from xref table
				$xref_params  = [ 'subscription_id' => $subscription_id ];
				$xref_ignored = [ 'column'  => 'service_id', 'values' => $service_values ];
				\DB::delete_xref_data( 'xref_service_subscription', $xref_params, $xref_ignored );

                if ( !empty( $service_values ) ) {
					foreach ( $service_values as $service_id ) {

						$service_data = [
							'values' => [
								'subscription_id' => [
									'value' => $subscription_id,
									'type'  => \PDO::PARAM_INT
								],
								'service_id' => [
									'value' => $service_id,
									'type'  => \PDO::PARAM_INT
								]
							]
						];

						$dupe_params = [
							'field' => [ 'subscription_id' => $subscription_id, 'service_id' =>$service_id ]
						];
			
						$dupe_count = \DB::check_duplicate( 'xref_service_subscription', $dupe_params );

						if ( !$dupe_count ) {
						// Save info to database
							\DB::save_to_db( 'xref_service_subscription', $service_data );
						}
					}
				}

				\DB::dbh()->commit();

				return \JSONRPC::build_result( TRUE, 'save_success', [ 'subscription_id' => $subscription_id ] );

			} catch ( Exception $e ) {
			// Something went wrong while saving device, rollback and return

				\DB::dbh()->rollback();

				return \JSONRPC::build_result( FALSE, 'save_failed' );
			}
		}

		return \JSONRPC::build_result( FALSE, $check_criteria );

	}
	
?>
