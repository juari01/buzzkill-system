<?php

use Atlas\Framework\Form;
use Atlas\Framework\Form\Element;

// Close session writing
	session_write_close();

	if ( isset( $_POST['subscription_id'] ) ) {
		$get_subscription = new jsonrpc\method( 'admin.subscription.get' );
		$get_subscription->param( 'api_token',    $jsonrpc_api_token );
		$get_subscription->param( 'hash',         $_SESSION['user']['hash'] );
		$get_subscription->param( 'subscription_id',  $_POST['subscription_id'] );
		$get_subscription->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_subscription );
	}

        // Get Services
        $get_services = new jsonrpc\method( 'admin.subscription.get_service' );
        $get_services->param( 'api_token', $jsonrpc_api_token );
        $get_services->param( 'hash',      $_SESSION['user']['hash'] );
        $get_services->param( 'subscription_id',  isset( $_POST['subscription_id'] ) ? $_POST['subscription_id'] : NULL );
        $get_services->id = $jsonrpc_client->generate_unique_id();

        $jsonrpc_client->method( $get_services );


		$jsonrpc_client->send();


	try {
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

	// Get jsonrpc results
		if ( isset( $_POST['subscription_id'] ) && $result[ $get_subscription->id ]['status'] ) {
			$subscription = $result[ $get_subscription->id ]['data'][0];
		}

        if ( $result[ $get_services->id ]['status'] ) {
			$services_rows = $result[ $get_services->id ]['data'];
		}

		$subscription_form = new Form( $form_templates['main_form'] );
		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );
		
		$subscription_form->add_element( new Element ( 'text', [
		'label' => 'Name',
		'name'  => 'name',
		'value' => ( isset( $subscription['name'] ) ? $subscription['name'] : '' ),
		'class' => 'width-300px label-required'
		] ) );

        $subscription_form->add_element( new Element ( 'text', [
        'label' =>'Every',
        'name' => 'count',
        'value' => ( isset( $subscription['count'] ) ? $subscription['count'] : '' ),
        'class' => 'width-100px label-required numbers_only'
        ] ) );

        $unit_option = [
            [
            'value'   => '0',
            'display' => '[Select]'
            ],
            [
                'display' => 'Day(s)',
                'value'   => 'd'
            ],
            [
                'display' => 'Week(s)',
                'value'   => 'w'
            ],
            [
                'display' => 'Month(s)',
                'value'   => 'm'
            ],
            [
                'display' => 'Year(s)',
                'value'   => 'y'
            ]
        ];
        
        $subscription_form->add_element( new Element( 'select', [
        'label'    => '',
        'name' 	   => 'unit',
        'selected' => ( isset( $subscription['unit'] ) ? $subscription['unit']: '' ),
        'options'  => $unit_option,
        'class'    => 'width-300px label-required',
        'params'   => '{allow_single_deselect: true}'
		] ) );

		$subscription_form->add_element( new Element ( 'text', [
			'label' =>'Price',
			'name' => 'price',
			'value' => ( isset( $subscription['price'] ) ? $subscription['price'] : '' ),
			'class' => 'width-100px label-required float_only'
		] ) );

        if ( isset( $subscription['subscription_id'] ) ) {

			$subscription_form->add_element( new Element( 'hidden', [
			'name' => 'subscription_id',
			'value' => $subscription['subscription_id']
			] ) );
		}

        foreach ( $services_rows as $service ) {
			$service_options[] = [
				'display' => $service['name'],
				'name'    => 'service',
				'value'   => $service['service_id'],
				'checked' => ( !empty( $service['enabled'] ) ? TRUE : FALSE )
			];
		}

        $service_form = new Form( $form_templates['main_form'] );

		$service_form->add_element( new Element( 'checkbox', [
			'type'    => 'checkbox',
			'label'   => 'Service Option',
			'options' => ( !empty( $service_options ) ? $service_options : '' )
		] ));

		
		$content_addedit = str_replace( '%FORM_CONTENT%',
			App::form_wrapper( 'subscription_save', [
				'Subscription Form' => [
					'content' =>  [
						'Subscription Information' => $subscription_form->render(),
						'Service Information' => $service_form->render()
					]
				],
			] ),
			$content_addedit
		);

		$content_addedit = str_replace( '%BACK_BUTTON_FUNCTION%', 'back-subscription', $content_addedit );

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
