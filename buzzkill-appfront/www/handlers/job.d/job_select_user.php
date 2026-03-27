<?php 

    use Atlas\Framework\Form\Element;
    use Atlas\Framework\Form;
// Close session writing
	session_write_close();

	$get_users = new jsonrpc\method( 'admin.user.get' );
	$get_users->param( 'api_token', $jsonrpc_api_token );
	$get_users->param( 'hash',      $_SESSION['user']['hash'] );
	$get_users->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_users );
	$jsonrpc_client->send();

	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );
    
    require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
    $select_user_form = new Form( $form_templates['main_form'] );

            $select_user_form->add_element( new Element('hidden', [
                'label' => 'job_id',
                'name'  => 'job_id',
                'value' => ( isset( $_POST['job_id'] ) ? $_POST['job_id'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

           $select_user_form->add_element( new Element( 'hidden', [
                'label' => 'job_customer_id',
                'name'  => 'job_customer_id',
                'value' => ( isset( $_POST['job_customer_id'] ) ? $_POST['job_customer_id'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $select_user_form->add_element( new Element( 'hidden', [
                'label' => 'profile_id',
                'name'  => 'payment_profile_id',
                'value' => ( isset( $_POST['job_profile_id'] ) ? $_POST['job_profile_id'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $select_user_form->add_element( new Element( 'hidden', [
                'label' => 'job_adn_profile',
                'name'  => 'job_adn_profile',
                'value' => ( isset( $_POST['job_adn_profile'] ) ? $_POST['job_adn_profile'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $select_user_form->add_element( new Element( 'hidden', [
                'label' => 'job_payment_profile',
                'name'  => 'job_payment_profile',
                'value' => ( isset( $_POST['job_payment_profile'] ) ? $_POST['job_payment_profile'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $select_user_form->add_element( new Element( 'hidden', [
                'label' => 'property',
                'name'  => 'job_property_id',
                'value' => ( isset( $_POST['job_property_id'] ) ? $_POST['job_property_id'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $select_user_form->add_element( new Element( 'hidden', [
                'label' => '',
                'name'  => 'job_customer_name',
                'value' => ( isset( $_POST['job_customer_name'] ) ? $_POST['job_customer_name'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $select_user_form->add_element( new Element( 'hidden', [
                'label' => '',
                'name'  => 'job_property_name',
                'value' => ( isset( $_POST['job_property_name'] ) ? $_POST['job_property_name'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
 
            $select_user_form->add_element( new Element('hidden', [
                'label' => 'job_service_id',
                'name'  => 'job_service_id',
                'value' => ( isset( $_POST['job_service_id'] ) ? $_POST['job_service_id'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $select_user_form->add_element( new Element('hidden', [
                'label' => 'job_service_name',
                'name'  => 'job_service_name',
                'value' => ( isset( $_POST['job_service_name'] ) ? $_POST['job_service_name'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $select_user_form->add_element( new Element( 'hidden', [
                'label' => 'job_price',
                'name'  => 'job_price',
                'value' => ( isset( $_POST['job_price'] ) ? $_POST['job_price'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $select_user_form->add_element( new Element('hidden', [
                'label' => 'job_start',
                'name'  => 'job_start',
                'value' => ( isset( $_POST['job_start'] ) ? $_POST['job_start'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $select_user_form->add_element( new Element('hidden', [
                'label' => 'job_end',
                'name'  => 'job_end',
                'value' => ( isset( $_POST['job_end'] ) ? $_POST['job_end'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $select_user_form->add_element( new Element('hidden', [
                'label' => 'job_complete',
                'name'  => 'job_complete',
                'value' => ( isset( $_POST['job_complete'] ) ? $_POST['job_complete'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
        	
            $table_user = [
                'header' => [
                    [
                        'value' => 'User'
                    ],
                    [
                        'value' => 'Action'
                    ],
                ]
            ];
        

        if ( isset( $_POST['job_customer_id'] ) && $result[ $get_users->id ]['status'] ) {
 
            foreach ( $result[ $get_users->id ]['data'] as $user ) {

            $select_job_first_name = $user[ 'first_name' ];
            $select_job_last_name  = $user[ 'last_name' ];
            $select_job_name       = $select_job_first_name . ' ' . $select_job_last_name;

            $select_button = new Form( $form_templates['main_form'] );
            $select_button->add_element( new Element( 'button', [
                'name'  => $select_job_name,
                'value' => 'Select',
                'data_id' => $user['user_id'],
                'class' => 'label-required select-user-by-id'
            ] ));
            
			$table_user['body'][] = [
				'data'  => [
					[
						'attr'  => 'user_id',
						'value' => $user['user_id']
					]
				],
				'cells' => [
					[
						'value' => $user['first_name'] . ' ' . $user['last_name']
					],
					[
						'value' => $select_button->render()
					],
				]
			];
		    }
        }

    if ( $result[ $get_users->id ]['status'] ) {
       
        include("{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php");
        $select_user_addedit = str_replace( 
             '%USER_TABLE_CONTENT%', 
            App::table_display( $table_user ), 
            $select_user_addedit );

		echo json_encode( [
			'status'  => TRUE,
			'content' => $select_user_addedit . $select_user_form->render()
		] );
	} else {
		echo json_encode( [
			'status' => FALSE,
			'errors' => $result[ $get_users->id ]['message']
		] );
	}

?>
