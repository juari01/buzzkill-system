<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request
	$zone_save = new jsonrpc\method( 'admin.zone.save' );
	$zone_save->param( 'api_token', $jsonrpc_api_token );
	$zone_save->param( 'hash',      $_SESSION['user']['hash'] );

	$zone_save->param( [
		'values' => $_POST
	] );

	if ( isset( $_POST['zone_id'] ) ) {
		$zone_save->param( [
			'where' => [
				'zone_id' => $_POST['zone_id']
			]
		] );
	}

	$zone_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $zone_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $zone_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $zone_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $zone_save->id ]['message'],
				'data'   => $result[ $zone_save->id ]['data']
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
