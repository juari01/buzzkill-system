<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request
	$service_save = new jsonrpc\method( 'admin.service.save' );
	$service_save->param( 'api_token', $jsonrpc_api_token );
	$service_save->param( 'hash',      $_SESSION['user']['hash'] );

	$service_save->param( [
		'values' => $_POST
	] );

	if ( isset( $_POST['service_id'] ) ) {
		$service_save->param( [
			'where' => [
				'service_id' => $_POST['service_id']
			]
		] );
	}

	$service_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $service_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $service_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $service_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $service_save->id ]['message'],
				'data'   => $result[ $service_save->id ]['data']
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
