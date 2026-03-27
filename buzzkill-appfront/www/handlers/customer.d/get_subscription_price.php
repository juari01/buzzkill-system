<?php

// Close session writing
	session_write_close();

// Start JSON-RPC Request


	$customer_subscrption_price = new jsonrpc\method( 'customer.get_subscription_price' );
	$customer_subscrption_price->param( 'api_token',  $jsonrpc_api_token );
	$customer_subscrption_price->param( 'hash',       $_SESSION['user']['hash'] );
	$customer_subscrption_price->param( 'user_id',	  $_SESSION['user']['user_id'] );
	$customer_subscrption_price->param( 'subscription_id',$_POST['subscription_id'] );

	$customer_subscrption_price->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $customer_subscrption_price );
	$jsonrpc_client->send();

	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $customer_subscrption_price->id ]['status'] ) {

            $subscription_price = $result[ $customer_subscrption_price->id ]['data'];
            $price = $subscription_price['price'];

			echo json_encode( [
				'status'  => 'success',
				'content' => '',
				'data'    => $price
				// 'data'    => $result[ $customer_subscrption_price->id ]['data']
			] );
		} else {
			echo json_encode( [
				'status' => 'error',
				'errors' => $result[ $customer_subscrption_price->id ]['message'],
				'data'   => $result[ $customer_subscrption_price->id ]['data']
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
