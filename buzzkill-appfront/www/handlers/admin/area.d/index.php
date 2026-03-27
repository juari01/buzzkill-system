<?php

// Close session writing
	session_write_close();

	$get_area = new jsonrpc\method( 'admin.area.get' );
	$get_area->param( 'api_token', $jsonrpc_api_token );
	$get_area->param( 'hash',      $_SESSION['user']['hash'] );
	$get_area->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_area );
	$jsonrpc_client->send(); 
		
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( $result[ $get_area->id ]['status'] ) {
		$table_area = [
			'header' => [
				[
					'value' => 'Name'
				]
			]
		];

		foreach ( $result[ $get_area->id ]['data'] as $area ) {
			$table_area['body'][] = [
				'data'  => [
					[
						'attr'  => 'area_id',
						'value' => $area['area_id']
					]
				],
				'cells' => [
					[
						'value' => $area['name'] 
					]
				]
			];
		}

		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );

		$content_index = str_replace( '%TABLE_CONTENT%', table_display( $table_area ), $content_index );

		$content_index = str_replace( '%ADD_BUTTON_VALUE%',    'Add Area', $content_index );
		$content_index = str_replace( '%ADD_BUTTON_FUNCTION%', 'add-area', $content_index );

		echo json_encode( [
			'status'  => 'success',
			'content' => $content_index
		] );
	} else {
		echo json_encode( [
			'status' => 'error',
			'errors' => $result[ $get_area->id ]['message']
		] );
	}

?>
