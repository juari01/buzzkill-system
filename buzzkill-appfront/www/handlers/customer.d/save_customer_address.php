<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request


	$customer_address_save = new jsonrpc\method( 'customer.save_customer_address' );
	$customer_address_save->param( 'api_token',      $jsonrpc_api_token );
	$customer_address_save->param( 'hash',           $_SESSION['user']['hash'] );
	$customer_address_save->param( 'address_id',     $_POST['address_id'] );
	$customer_address_save->param( 'address1',       $_POST['address1'] );
	$customer_address_save->param( 'address2',       $_POST['address2'] );
	$customer_address_save->param( 'city',           $_POST['city'] );
	$customer_address_save->param( 'state_id',	     $_POST['state_id'] );
	$customer_address_save->param( 'zip',            $_POST['zip'] );
    $customer_address_save->param( 'type_id',        $_POST['type_id'] );
    $customer_address_save->param( 'customer_id',    $_POST['customer_id'] );

	$customer_address_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $customer_address_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $customer_address_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $customer_address_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $customer_address_save->id ]['message'],
				'data'   => $result[ $customer_address_save->id ]['data']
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
