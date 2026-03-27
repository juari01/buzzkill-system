<?php

use Atlas\Framework\Form;
use Atlas\Framework\Form\Element;

// Close session writing
	session_write_close();

	if ( isset( $_POST['area_id'] ) ) {
		$get_areas = new jsonrpc\method( 'admin.area.get' );
		$get_areas->param( 'api_token',    $jsonrpc_api_token );
		$get_areas->param( 'hash',         $_SESSION['user']['hash'] );
		$get_areas->param( 'area_id',  $_POST['area_id'] );
		$get_areas->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_areas );
	}


		$jsonrpc_client->send();


	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

	// Get jsonrpc results
		if ( isset( $_POST['area_id'] ) && $result[ $get_areas->id ]['status'] ) {
			$areas = $result[ $get_areas->id ]['data'][0];
		}

		$areas_form = new Form( $form_templates['main_form'] );
		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );
		
		$areas_form->add_element( new Element ( 'text', [
		'label' => 'Name',
		'name' => 'name',
		'value' => ( isset( $areas['name'] ) ? $areas['name'] : '' ),
		'class' => 'width-300px label-required'
		] ) );


		if ( isset( $areas['area_id'] ) ) {

			$areas_form->add_element( new Element( 'hidden', [
			'name' => 'area_id',
			'value' => $areas['area_id']
			] ) );

		}

		$content_addedit = str_replace( '%FORM_CONTENT%',
			App::form_wrapper( 'area_save', [
				'Area Form' => [
					'content' =>  [
						'Area Information' => $areas_form->render()
					]
				],
			] ),
			$content_addedit
		);

		$content_addedit = str_replace( '%BACK_BUTTON_FUNCTION%', 'back-area', $content_addedit );

		echo json_encode( [
			'status'  => 'success',
			'content' => $content_addedit
		] );
	} catch ( Exception $e ) {
		error_log( 'DEBUG: ' . $jsonrpc_client->result_raw );

		echo json_encode( [
			'status'  => FALSE,
			'errors' => $jsonrpc_client->result_raw
		] );
	}

?>
