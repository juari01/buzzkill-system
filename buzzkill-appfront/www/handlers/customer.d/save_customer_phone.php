<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request


	$customer_phone_save = new jsonrpc\method( 'customer.save_phone_number' );
	$customer_phone_save->param( 'api_token',      $jsonrpc_api_token );
	$customer_phone_save->param( 'hash',           $_SESSION['user']['hash'] );
	$customer_phone_save->param( 'phone_id',       $_POST['phone_id'] );
	$customer_phone_save->param( 'phone_number',   $_POST['phone_number'] );
	$customer_phone_save->param( 'type_id',	       $_POST['type_id'] );
	$customer_phone_save->param( 'is_sms_isCheck', $_POST['is_sms_isCheck'] );
   $customer_phone_save->param( 'customer_id',$_POST['customer_id'] );

	$customer_phone_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $customer_phone_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $customer_phone_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $customer_phone_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $customer_phone_save->id ]['message'],
				'data'   => $result[ $customer_phone_save->id ]['data']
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
