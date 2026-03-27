<?php

// Close session writing
	session_write_close();

	$get_zone = new jsonrpc\method( 'admin.zone.get' );
	$get_zone->param( 'api_token', $jsonrpc_api_token );
	$get_zone->param( 'hash',      $_SESSION['user']['hash'] );
	$get_zone->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_zone );
	$jsonrpc_client->send(); 
		
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( $result[ $get_zone->id ]['status'] ) {
		$table_zone = [
			'header' => [
				[
					'value' => 'Zone'
				],
				[
					'value' => 'Area'
				]
			]
		];

		foreach ( $result[ $get_zone->id ]['data'] as $zone ) {
			$table_zone['body'][] = [
				'data'  => [
					[
						'attr'  => 'zone_id',
						'value' => $zone['zone_id']
					]
				],
				'cells' => [
					[
						'value' => $zone['zone_name'] 
					],
					[
						'value' => $zone['area_name'] 
					]
				]
			];
		}

		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );

		$content_index = str_replace( '%TABLE_CONTENT%', table_display( $table_zone ), $content_index );

		$content_index = str_replace( '%ADD_BUTTON_VALUE%',    'Add zone', $content_index );
		$content_index = str_replace( '%ADD_BUTTON_FUNCTION%', 'add-zone', $content_index );

		echo json_encode( [
			'status'  => 'success',
			'content' => $content_index
		] );
	} else {
		echo json_encode( [
			'status' => 'error',
			'errors' => $result[ $get_zone->id ]['message']
		] );
	}

?>
