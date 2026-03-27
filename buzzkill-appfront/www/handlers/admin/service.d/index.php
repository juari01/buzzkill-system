<?php

// Close session writing
	session_write_close();

	$get_service = new jsonrpc\method( 'admin.service.get' );
	$get_service->param( 'api_token', $jsonrpc_api_token );
	$get_service->param( 'hash',      $_SESSION['user']['hash'] );
	$get_service->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_service );
	$jsonrpc_client->send(); 
		
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( $result[ $get_service->id ]['status'] ) {
		$table_service = [
			'header' => [
				[
					'value' => 'Name'
				],
				[
					'value' => 'Price'
				]
			]
		];

		foreach ( $result[ $get_service->id ]['data'] as $service ) {
			$table_service['body'][] = [
				'data'  => [
					[
						'attr'  => 'service_id',
						'value' => $service['service_id']
					]
				],
				'cells' => [
					[
						'value' => $service['name'] 
					],
					[
						'value' => $service['price'] 
					]
				]
			];
		}

		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );

		$content_index = str_replace( '%TABLE_CONTENT%', table_display( $table_service ), $content_index );

		$content_index = str_replace( '%ADD_BUTTON_VALUE%',    'Add Service', $content_index );
		$content_index = str_replace( '%ADD_BUTTON_FUNCTION%', 'add-service', $content_index );

		echo json_encode( [ 
			'status'  => 'success',
			'content' => $content_index
		] );
	} else {
		echo json_encode( [
			'status' => 'error',
			'errors' => $result[ $get_service->id ]['message']
		] );
	}

?>
