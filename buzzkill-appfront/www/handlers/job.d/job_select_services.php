	<?php

    use Atlas\Framework\Form\Element;
    use Atlas\Framework\Form;

// Close session writing
	session_write_close();

    include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );
    require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );

	$get_service = new jsonrpc\method( 'admin.service.get' );
	$get_service->param( 'api_token', $jsonrpc_api_token );
	$get_service->param( 'hash',      $_SESSION['user']['hash'] );
	$get_service->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_service );
	$jsonrpc_client->send(); 
		
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( $result[ $get_service->id ]['status'] ) {

		$job_service_form = new Form( $form_templates['main_form'] );

		$table_service = [
			'header' => [
				[
					'value' => 'Name'
				],
				[
					'value' => 'Price'
                ],
                [
					'value' => 'Action'
				]
			]
		];

        $job_service_form->add_element( new Element( 'hidden', [
            'label' => 'job_id',
            'name'  => 'job_id',
            'value' => ( isset( $_POST['job_id'] ) ? $_POST['job_id'] : '' ),
            'class' => 'width-300px label-required'
        ] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_user_id',
			'name'  => 'job_user_id',
			'value' => ( isset( $_POST['job_user_id'] ) ? $_POST['job_user_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

        $job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_customer_id',
			'name'  => 'job_customer_id',
			'value' => ( isset( $_POST['job_customer_id'] ) ? $_POST['job_customer_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

        $job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_property_id',
			'name'  => 'job_property_id',
			'value' => ( isset( $_POST['job_property_id'] ) ? $_POST['job_property_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_user_name',
			'name'  => 'job_user_name',
			'value' => ( isset( $_POST['job_user_name'] ) ? $_POST['job_user_name'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_customer_name',
			'name'  => 'job_customer_name',
			'value' => ( isset( $_POST['job_customer_name'] ) ? $_POST['job_customer_name'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_property_name',
			'name'  => 'job_property_name',
			'value' => ( isset( $_POST['job_property_name'] ) ? $_POST['job_property_name'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_customer_name',
			'name'  => 'job_customer_name',
			'value' => ( isset( $_POST['job_customer_name'] ) ? $_POST['job_customer_name'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'profile_id',
			'name'  => 'payment_profile_id',
			'value' => ( isset( $_POST['job_profile_id'] ) ? $_POST['job_profile_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_adn_profile',
			'name'  => 'job_adn_profile',
			'value' => ( isset( $_POST['job_adn_profile'] ) ? $_POST['job_adn_profile'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_payment_profile',
			'name'  => 'job_payment_profile',
			'value' => ( isset( $_POST['job_payment_profile'] ) ? $_POST['job_payment_profile'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_start',
			'name'  => 'job_start',
			'value' => ( isset( $_POST['job_start'] ) ? $_POST['job_start'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_end',
			'name'  => 'job_end',
			'value' => ( isset( $_POST['job_end'] ) ? $_POST['job_end'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$job_service_form->add_element( new Element( 'hidden', [
			'label' => 'job_complete',
			'name'  => 'job_complete',
			'value' => ( isset( $_POST['job_complete'] ) ? $_POST['job_complete'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		foreach ( $result[ $get_service->id ]['data'] as $service ) {
    
			$job_select_form = new Form( $form_templates['main_form'] );

			$job_select_form->add_element( new Element( 'button' , [
				'name'  => $service['name'],
				'value' => 'Select',
				'data_id' =>  $service['service_id'],
				'class' => 'label-required select-services-by-id'
			] ));

			$table_service['body'][] = [
				'data'  => [
					[
						'attr'  => 'service_id',
						'value' => $service['service_id']
					]
				],
				'cells' => [
					[
						'value' => $service['name'] 
					],
					[
						'value' => $service['price'] 
                    ],
                    [
						'value' => $job_select_form->render()
					]
				]
			];
		}


		$select_services_addedit = str_replace( '%SERVICES_CONTENT%', table_display( $table_service ), $select_services_addedit );

		echo json_encode( [ 
			'status'  => 'success',
			'content' => $select_services_addedit . $job_service_form->render()
		] );
	} else {
		echo json_encode( [
			'status' => 'error',
			'errors' => $result[ $get_service->id ]['message']
		] );
	}

?>
