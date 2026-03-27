<?php

// Close session writing
	session_write_close();

	$get_subscription = new jsonrpc\method( 'admin.subscription.get' );
	$get_subscription->param( 'api_token', $jsonrpc_api_token );
	$get_subscription->param( 'hash',      $_SESSION['user']['hash'] );
	$get_subscription->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_subscription );
	$jsonrpc_client->send(); 
		
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( $result[ $get_subscription->id ]['status'] ) {
		$table_subscription = [
			'header' => [
				[
					'value' => 'Name'
                ],
				[
					'value' => 'Count'
                ],
				[
					'value' => 'Unit'
				],
				[
					'value' => 'Price'
				]
			]
		];

		foreach ( $result[ $get_subscription->id ]['data'] as $subscription ) {
			$table_subscription['body'][] = [
				'data'  => [
					[
						'attr'  => 'subscription_id',
						'value' => $subscription['subscription_id']
					]
				],
				'cells' => [
					[
						'value' => $subscription['name'] 
                    ],
					[
						'value' => $subscription['count'] 
                    ],
					[
						'value' => get_unit( $subscription['unit'] ) 
					],
					[
						'value' => $subscription['price'] 
					]
				]
			];
		}

		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );

		$content_index = str_replace( '%TABLE_CONTENT%', table_display( $table_subscription ), $content_index );

		$content_index = str_replace( '%ADD_BUTTON_VALUE%',    'Add Subscription', $content_index );
		$content_index = str_replace( '%ADD_BUTTON_FUNCTION%', 'add-subscription', $content_index );

		echo json_encode( [ 
			'status'  => 'success',
			'content' => $content_index
		] );
	} else {
		echo json_encode( [
			'status' => 'error',
			'errors' => $result[ $get_subscription->id ]['message']
		] );
	}

?>
