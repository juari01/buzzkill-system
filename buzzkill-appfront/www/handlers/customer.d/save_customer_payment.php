<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request

	$customer_payment_save = new jsonrpc\method( 'customer.save_customer_payment' );
	$customer_payment_save->param( 'api_token',      $jsonrpc_api_token );
	$customer_payment_save->param( 'hash',           $_SESSION['user']['hash'] );
	$customer_payment_save->param( 'custmer_type',   $_POST['custmer_type'] );
	$customer_payment_save->param( 'first_name',     $_POST['first_name'] );
	$customer_payment_save->param( 'last_name',      $_POST['last_name'] );
	$customer_payment_save->param( 'company',        $_POST['company'] );
	$customer_payment_save->param( 'address',        $_POST['address'] );
	$customer_payment_save->param( 'city',           $_POST['city'] );
	$customer_payment_save->param( 'state',          $_POST['state'] );
	$customer_payment_save->param( 'zip',            $_POST['zip'] );
	$customer_payment_save->param( 'country',        $_POST['country'] );
	$customer_payment_save->param( 'card_number',    $_POST['card_number'] );
	$customer_payment_save->param( 'expiration_date',$_POST['expiration_date'] );
	$customer_payment_save->param( 'card_expire',	 $_POST['card_expire'] );
	$customer_payment_save->param( 'card_type',		 $_POST['card_type'] );
	$customer_payment_save->param( 'customer_id',    $_POST['customer_id'] );
	$customer_payment_save->param( 'profile_id',     $_POST['profile_id'] );
	$customer_payment_save->param( 'payment_id',     $_POST['payment_id'] );

	$customer_payment_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $customer_payment_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $customer_payment_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $customer_payment_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $customer_payment_save->id ]['message'],
				'data'   => $result[ $customer_payment_save->id ]['data']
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
