<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request

	$customer_subscription_save = new jsonrpc\method( 'customer.save_customer_subscription' );
	$customer_subscription_save->param( 'api_token',      $jsonrpc_api_token );
	$customer_subscription_save->param( 'hash',           $_SESSION['user']['hash'] );
    $customer_subscription_save->param( 'd_w_m_y',	  	  ( isset( $_POST['d_w_m_y'] ) ? $_POST['d_w_m_y'] : '' ) );
    $customer_subscription_save->param( 'customer_id',	  $_POST['customer_id'] );
    $customer_subscription_save->param( 'property_id',	  $_POST['property_id'] );
	$customer_subscription_save->param( 'subscription_id',$_POST['subscription_id'] );
	$customer_subscription_save->param( 'xref_subscription_id', ( isset( $_POST['xref_subscription_id'] ) ? $_POST['xref_subscription_id'] : '' ) );

	$customer_subscription_save->param( 'start_day',( isset( $_POST['start_day'] ) ? $_POST['start_day'] : '' ) );
	$customer_subscription_save->param( 'end_day',  ( isset( $_POST['end_day'] ) ? $_POST['end_day'] : '' ) );
	
    $customer_subscription_save->param( 'start_date',( isset( $_POST['start_date'] ) ? $_POST['start_date'] : '' ) );
	$customer_subscription_save->param( 'end_date',  ( isset( $_POST['end_date'] ) ? $_POST['end_date'] : '' ) );
    
    $customer_subscription_save->param( 'start_month',( isset( $_POST['start_month'] ) ? $_POST['start_month'] : '' ) );
	$customer_subscription_save->param( 'end_month',  ( isset( $_POST['end_month'] ) ? $_POST['end_month'] : '' ) );

    $customer_subscription_save->param( 'price',          $_POST['price'] );
	$customer_subscription_save->param( 'active',	      $_POST['active'] );


	$customer_subscription_save->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $customer_subscription_save );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $customer_subscription_save->id ]['status'] ) {

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $result[ $customer_subscription_save->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $customer_subscription_save->id ]['message'],
				'data'   => $result[ $customer_subscription_save->id ]['data']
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
