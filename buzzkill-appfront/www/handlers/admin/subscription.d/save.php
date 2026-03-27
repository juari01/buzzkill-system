<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request
	$subscription_save = new jsonrpc\method( 'admin.subscription.save' );
	$subscription_save->param( 'api_token', $jsonrpc_api_token );
	$subscription_save->param( 'hash',      $_SESSION['user']['hash'] );

	$subscription_save->param( [
		'values' => $_POST
	] );

	if ( isset( $_POST['subscription_id'] ) ) {
		$subscription_save->param( [
			'where' => [
				'subscription_id' => $_POST['subscription_id']
			]
		] );
	}

	$subscription_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $subscription_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $subscription_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $subscription_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $subscription_save->id ]['message'],
				'data'   => $result[ $subscription_save->id ]['data']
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
