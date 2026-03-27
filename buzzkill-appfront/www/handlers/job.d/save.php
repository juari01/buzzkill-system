<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request

	$job_save = new jsonrpc\method( 'job.save' );
	$job_save->param( 'api_token',      $jsonrpc_api_token );
	$job_save->param( 'hash',           $_SESSION['user']['hash'] );
    $job_save->param( 'job_id',	  	    ( isset( $_POST['job_id'] ) ? $_POST['job_id'] :''));
    $job_save->param( 'customer_id',	$_POST['customer_id'] );
    $job_save->param( 'user_id',		( isset( $_POST['user_id'] ) ? $_POST['user_id'] :''));
	$job_save->param( 'property_id',    $_POST['property_id'] );
	$job_save->param( 'service_id',     $_POST['service_id'] );
	$job_save->param( 'payment_id',     ( isset( $_POST['payment_id'] ) ? $_POST['payment_id'] :''));
	$job_save->param( 'price',          $_POST['price'] );
	$job_save->param( 'start',          $_POST['start'] );
	$job_save->param( 'end',            $_POST['end'] );
	$job_save->param( 'complete',       $_POST['complete'] );

	$job_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $job_save );
	$jsonrpc_client->send();



	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $job_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $job_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $job_save->id ]['message'],
				'data'   => $result[ $job_save->id ]['data']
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
