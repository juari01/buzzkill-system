<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request


	$customer_remarks_save = new jsonrpc\method( 'customer.save_remarks' );
	$customer_remarks_save->param( 'api_token',   $jsonrpc_api_token );
	$customer_remarks_save->param( 'hash',        $_SESSION['user']['hash'] );
	$customer_remarks_save->param( 'user_id',	  $_SESSION['user']['user_id'] );
	$customer_remarks_save->param( 'customer_id', $_POST['customer_id'] );
	$customer_remarks_save->param( 'remarks',	  $_POST['remarks'] );


	$customer_remarks_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $customer_remarks_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $customer_remarks_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $customer_remarks_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $customer_remarks_save->id ]['message'],
				'data'   => $result[ $customer_remarks_save->id ]['data']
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
