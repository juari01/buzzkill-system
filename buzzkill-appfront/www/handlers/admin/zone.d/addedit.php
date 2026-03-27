<?php

use Atlas\Framework\Form;
use Atlas\Framework\Form\Element;

// Close session writing
	session_write_close();

	if ( isset( $_POST['zone_id'] ) ) {
		$get_zones = new jsonrpc\method( 'admin.zone.get' );
		$get_zones->param( 'api_token',    $jsonrpc_api_token );
		$get_zones->param( 'hash',         $_SESSION['user']['hash'] );
		$get_zones->param( 'zone_id',  $_POST['zone_id'] );
		$get_zones->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_zones );
	}

	$get_areas = new jsonrpc\method( 'admin.zone.get_area' );
	$get_areas->param( 'api_token', $jsonrpc_api_token );
	$get_areas->param( 'hash',      $_SESSION['user']['hash'] );
	$get_areas->param( 'area_id',  isset( $_POST['area_id'] ) ? $_POST['area_id'] : NULL );
	$get_areas->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_areas );


		$jsonrpc_client->send();


	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

	// Get jsonrpc results
		if ( isset( $_POST['zone_id'] ) && $result[ $get_zones->id ]['status'] ) {
			$zones = $result[ $get_zones->id ]['data'][0];
		}

		if ( $result[ $get_areas->id ]['status'] ) {
			$area_rows = $result[ $get_areas->id ]['data'];
		}

		$zone_form = new Form( $form_templates['main_form'] );
		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );
		
		$zone_form->add_element( new Element ( 'text', [
		'label' => 'Name',
		'name' => 'name',
		'value' => ( isset( $zones['zone_name'] ) ? $zones['zone_name'] : '' ),
		'class' => 'width-300px label-required'
		] ) );


		if ( isset( $zones['zone_id'] ) ) {

			$zone_form->add_element( new Element( 'hidden', [
			'name' => 'zone_id',
			'value' => $zones['zone_id']
			] ) );

		}

		// Create the area Options form
		$area_option = array( array(
            'value'   => '0',
            'display' => '[Select]'
        ) );

		if ( !empty( $area_rows ) ) {
		foreach ( $area_rows as $area ) {
			$area_option[] = [
				'display' => $area['name'],
				'name'    => 'area',
				'value'   => $area['area_id']
			];
		}
		}

		$zone_form->add_element( new Element( 'select', [
			'label'    => 'Area',
			'name' 	   => 'area_id',
			'selected' => ( isset( $zones['area_id'] ) ? $zones['area_id']: '' ),
			'options'  =>$area_option,
			'class'    => 'width-300px label-required',
			'params'   => '{allow_single_deselect: true}'
		] ) );

		$content_addedit = str_replace( '%FORM_CONTENT%',
			App::form_wrapper( 'zone_save', [
				'Zone Form' => [
					'content' =>  [
						'Zone Information' => $zone_form->render()
					]
				],
			] ),
			$content_addedit
		);

		$content_addedit = str_replace( '%BACK_BUTTON_FUNCTION%', 'back-zone', $content_addedit );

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
