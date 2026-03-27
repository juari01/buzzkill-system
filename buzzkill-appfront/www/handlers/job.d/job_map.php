<?php

// Close session writing
	session_write_close();

	$get_addresses = new jsonrpc\method( 'job.get_job_address' );
	$get_addresses->param( 'api_token', $jsonrpc_api_token );
	$get_addresses->param( 'hash',      $_SESSION['user']['hash'] );
	$get_addresses->param( 'user_id',   $_POST['user_id'] );
	$get_addresses->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_addresses );
	$jsonrpc_client->send(); 
		
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

	if ( $result[ $get_addresses->id ]['status'] ) {
		
		$addresses = $result[ $get_addresses->id ]['data'];

		$address = [];
			foreach ( $addresses as $addrs => $address_all){ 
				$address[$addrs] = $address_all['address1'];
				$address[$addrs] = $address_all['address2'];
				$address[$addrs] = $address_all['city'];
				$address[$addrs] = $address_all['state_abbr'];

				$address[$addrs] =  '{"location": "'. $address_all['address1'] . ' ' .  $address_all['address2'] . ' ' .  $address_all['city'] . ' ' . $address_all['state_abbr'] . '"},';
			}
				$job_address = implode("\n",$address );
	
		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );

		echo json_encode( [
			'status'  => 'success',
			'content' => $job_maps
		] );
	} else {
		echo json_encode( [
			'status' => 'error',
			'errors' => $result[ $get_addresses->id ]['message']
		] );
	}

?>
