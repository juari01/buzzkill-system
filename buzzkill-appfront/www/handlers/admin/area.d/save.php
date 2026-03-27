<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request
	$area_save = new jsonrpc\method( 'admin.area.save' );
	$area_save->param( 'api_token', $jsonrpc_api_token );
	$area_save->param( 'hash',      $_SESSION['user']['hash'] );

	$area_save->param( [
		'values' => $_POST
	] );

	if ( isset( $_POST['area_id'] ) ) {
		$area_save->param( [
			'where' => [
				'area_id' => $_POST['area_id']
			]
		] );
	}

	$area_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $area_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $area_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $area_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $area_save->id ]['message'],
				'data'   => $result[ $area_save->id ]['data']
			] );
		}
	} catch ( Exception $e ) {
		error_log( 'DEBUG: ' . $jsonrpc_client->result_raw );

		echo json_encode( [
			'status'  => FALSE,
			'errors' => $jsonrpc_client->result_raw
		] );
	}

?>
