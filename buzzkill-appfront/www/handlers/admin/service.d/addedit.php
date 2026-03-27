<?php

use Atlas\Framework\Form;
use Atlas\Framework\Form\Element;

// Close session writing
	session_write_close();

	if ( isset( $_POST['service_id'] ) ) {
		$get_service = new jsonrpc\method( 'admin.service.get' );
		$get_service->param( 'api_token',    $jsonrpc_api_token );
		$get_service->param( 'hash',         $_SESSION['user']['hash'] );
		$get_service->param( 'service_id',  $_POST['service_id'] );
		$get_service->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_service );

		$get_chemical = new jsonrpc\method( 'admin.service.get_chemical' );
		$get_chemical->param( 'api_token',  $jsonrpc_api_token );
		$get_chemical->param( 'hash',       $_SESSION['user']['hash'] );
		$get_chemical->param( 'service_id', isset( $_POST['service_id'] ) ? $_POST['service_id'] : NULL );
		$get_chemical->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_chemical );
	}


		$jsonrpc_client->send();


	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

	// Get jsonrpc results
		if ( isset( $_POST['service_id'] ) && $result[ $get_service->id ]['status'] ) {
			$service = $result[ $get_service->id ]['data'][0];
		}

		$service_form  = new Form( $form_templates['main_form'] );
		$chemical_form = new Form( $form_templates['main_form'] );
		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );
		
		$service_form->add_element( new Element ('text', [
		'label' => 'Name',
		'name'  => 'name',
		'value' => ( isset( $service['name'] ) ? $service['name'] : '' ),
		'class' => 'width-300px label-required'
		] ) );

		$service_form->add_element( new Element ('text', [
		'label' => 'Price',
		'name'  => 'price',
		'value' => ( isset( $service['price'] ) ? $service['price'] : '' ),
		'class' => 'width-300px label-required float_only'
		] ) );
		
		if ( isset( $service['service_id'] )) {

			$service_form->add_element( new Element('hidden', [
			'name'  => 'service_id',
			'value' => $service['service_id']
			] ));
		}
		
		if ( isset( $_POST['service_id'] )) {

			$service_chemical = $result[ $get_chemical->id ]['data'];

			$table_chemical = [ 
				'header' => [
					[
						'value' => 'Name'
					],
					[
						'value' => 'Quantity'
					],
					[
						'value' => 'Action'
					]
				]
			];

			foreach ( $service_chemical as $chemical ) {

				$chemical_id = $chemical['chemical_id'];
				$edit_chemical = new Form( $form_templates['main_form'] );
				$edit_chemical->add_element( new Element( 'button', [
					'name'  => 'edit-chemical-by-id',
					'value' => 'Edit',
					'data_id' => $chemical_id,
					'class' => 'label-required edit-chemical-by-id'
				] ));

				$table_chemical['body'][] = [ 
					'data'  => [
						[
							'attr'  => 'chemical_id',
							'value' => $chemical_id
						]
					],
					'cells' => [
						[
							'value' => $chemical['name']
						],
						[
							'value' => $chemical['quantity']
						],
						[
							'value' => $edit_chemical->render()
						]
					]
				];
			}

			$chemical_form = new Form( $form_templates['main_form'] );
			$chemical_form->add_element( new Element( 'button', [
				'name'  => 'add_chemical_service',
				'value' => 'Add Chemical',
				'class' => 'label-required add_chemical_service'
			] ));
		
			$tab_chemical 	 = App::table_display( $table_chemical );
			$content_addedit = str_replace('%FORM_CONTENT%',
				App::form_wrapper('service_save', [
					'Service Form' => [
						'content' =>  [
							'Service Information' => $service_form->render(),
							'Chemical' => $chemical_form->render() . $tab_chemical
						]
					],
				]),
				$content_addedit
			);

		} else {

			$content_addedit = str_replace('%FORM_CONTENT%',
				App::form_wrapper('service_save', [
					'Service Form' => [
						'content' =>  [
							'Service Information' => $service_form->render()
						]
					],
				]),
				$content_addedit
			);
		}

		$content_addedit = str_replace( '%BACK_BUTTON_FUNCTION%', 'back-service', $content_addedit );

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
