<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

// Close session writing
	session_write_close();


	if ( isset( $_POST['job_idtr'] ) ) {

		$get_job = new jsonrpc\method( 'job.get' );
		$get_job->param( 'api_token', $jsonrpc_api_token );
		$get_job->param( 'hash',      $_SESSION['user']['hash'] );
		$get_job->param( 'job_id',$_POST['job_idtr'] );
		$get_job->param( 'selected_job', 1 );
		$get_job->id = $jsonrpc_client->generate_unique_id();

		$jsonrpc_client->method( $get_job );
	}

	if ( isset( $_POST['service_id'] ) ) {

		$get_service = new jsonrpc\method( 'admin.service.get' );
		$get_service->param( 'api_token', $jsonrpc_api_token );
		$get_service->param( 'hash',      $_SESSION['user']['hash'] );
		$get_service->param( 'service_id',$_POST['service_id'] );
		$get_service->id = $jsonrpc_client->generate_unique_id();

		$jsonrpc_client->method( $get_service );
	}

	if ( isset(	$_POST['job_adn_profile'] ) && isset( $_POST['job_select_payment'] ) ) {

		$get_payment_profile = new jsonrpc\method( 'customer.get_payment_profile' );
		$get_payment_profile->param( 'api_token', $jsonrpc_api_token );
		$get_payment_profile->param( 'hash',      $_SESSION['user']['hash'] );
		$get_payment_profile->param( 'customer_id', isset( $_POST['job_customer_id'] ) ? $_POST['job_customer_id'] : NULL );
		$get_payment_profile->param( 'payment_id', isset( $_POST['job_adn_profile'] ) ? $_POST['job_adn_profile'] : NULL );
		$get_payment_profile->id = $jsonrpc_client->generate_unique_id();
		
		$jsonrpc_client->method( $get_payment_profile );
	}

		$jsonrpc_client->send();


	try {

        $result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
		$job_form = new Form( $form_templates['main_form'] );
		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );
        
		if ( isset( $_POST['job_idtr'] ) && $result[ $get_job->id ]['status'] ) {	
			$job_var = $result[ $get_job->id ]['data']['job'][0];
		}
		
		if ( isset( $_POST['job_adn_profile'] ) && isset( $_POST['job_select_payment'] ) && $result[ $get_payment_profile->id ]['status'] ) {
			
			$payments 	  = $result[ $get_payment_profile->id ]['data'];
			$display_card = "";

			foreach ( $payments as $payment){

				$card_type_payment 		= $payment['card_type'];
				$card_last_four_payment = $payment['last_four'];
				$card_expire_payment 	= $payment['expire'];
		
				$display_card = $card_type_payment . " " . $card_last_four_payment . " " . $card_expire_payment;
			}
		}

		if ( isset( $_POST['service_id'] ) && $result[ $get_service->id ]['status'] ) {
			
			$service = $result[ $get_service->id ]['data'][0];
		}


        $job_form->add_element( new Element( 'hidden', [
			'label' => 'job_id',
			'name'  => 'job_id',
			'value' =>  ( isset( $job_var['job_id'] ) ? $job_var['job_id'] : '' ) .
						( isset( $_POST['JSjob_id'] ) ? $_POST['JSjob_id'] : '' ) 
		] ));

		$job_form->add_element( new Element( 'hidden', [
			'label' => 'user_id',
			'name'  => 'user_id',
			'value' =>  ( isset( $job_var['user_id'] )   ? $job_var['user_id'] 	 :'') .
						( isset( $_POST['job_user_id'] ) ? $_POST['job_user_id'] :'') .
						( isset( $_POST['js_user_id'] )  ? $_POST['js_user_id']  :'') 
		] ));

        $job_form->add_element( new Element( 'hidden', [
			'label' => 'customer_id',
			'name'  => 'customer_id',
			'value' => ( isset( $_POST['customer_id'] ) 	  ? $_POST['customer_id'] : '' ) . 
					   ( isset( $_POST['job_customer_id'] )   ? $_POST['job_customer_id'] : '' ) . 
					   ( isset( $job_var['customer_id'] ) ? $job_var['customer_id'] : '' )	   
		] ));

		$job_form->add_element( new Element( 'hidden', [
			'label' => 'payment_profile_id',
			'name'  => 'payment_profile_id',
			'value' => ( isset( $_POST['job_profile_id'] ) ? $_POST['job_profile_id'] : '' ) .
					   ( isset( $job_var['payment_profile_id'] ) ? $job_var['payment_profile_id'] : '' )	   
		] ));

		$job_form->add_element( new Element( 'hidden', [
			'label' => 'job_adn_profile',
			'name'  => 'job_adn_profile',
			'value' => ( isset( $_POST['job_adn_profile'] ) ? $_POST['job_adn_profile'] : '' ) .
					   ( isset( $job_var['adn_paymentprofileid'] ) ? $job_var['adn_paymentprofileid'] : '' )	   
		] ));

		$job_form->add_element( new Element( 'hidden', [
			'label' => 'property_id',
			'name'  => 'property_id',
			'value' => ( isset( $_POST['property_id'] ) ? $_POST['property_id'] : '' ) . 
					   ( isset( $_POST['job_property_id'] ) ? $_POST['job_property_id'] : '' ) . 
					   ( isset( $job_var['property_id'] ) ? $job_var['property_id'] : '' )
		] ));

        $job_form->add_element( new Element( 'hidden', [
			'label' => 'service_id',
			'name'  => 'service_id',
			'value' => ( isset( $job_var['service_id'] )   ? $job_var['service_id']   : '' ) . 
				       ( isset( $service['service_id'] )   ? $service['service_id']   : '' ) .
				  	   ( isset( $_POST['job_service_id'] ) ? $_POST['job_service_id'] : '' )
		] ));

		if ( isset( $_POST['customer_id'] ) || isset( $_POST['job_customer_id'] ) || isset( $_POST['job_idtr'] ) ) {  

			$job_form->add_element( new Element('button',[
				'name'  => 'assigned_user',
				'value' => 'Assign user',
				'class' => 'label-required select-job-user-by-id width-150px'
			] ));

			$job_form->add_element( new Element( 'text', [
				'label'    => '',
				'name'     => 'job_user_name',
				'disabled' => 'DISABLED',
				'value'    => ( isset( $job_var['user_fname'] ) || isset( $job_var['user_fname'] ) ? $job_var['user_fname'] .' '. $job_var['user_lname']  : '') .
							  ( isset( $_POST['job_user_name'] ) ? $_POST['job_user_name'] : ''),
				'class' => 'width-300px label-required'
			] ));
		}

		$job_form->add_element( new Element( 'linebreak', [] ) );

        $job_form->add_element( new Element( 'button', [
			'name'  => 'customer',
			'value' => 'Select customer',
			'class' => 'label-required select-job-customer-by-id width-150px'
		] ) );

        $job_form->add_element( new Element( 'text', [
			'label' => '',
			'name'  => 'job_customer_name',
			'disabled' => 'DISABLED',
			'value' => ( isset( $_POST['customer_name'] ) 	  ? $_POST['customer_name'] : '') . 
					   ( isset( $_POST['job_customer_name'] ) ? $_POST['job_customer_name'] : '') . 
					   ( isset( $job_var['first_name'] ) || isset( $job_var['last_name'] ) ? $job_var['first_name'] .' '. $job_var['last_name']  : '') ,
			'class' => 'width-300px label-required'
		] ));
		
		 $job_form->add_element( new Element( 'linebreak', [] ) );
		
		if ( isset( $_POST['customer_id'] ) || isset( $_POST['job_customer_id'] ) || isset( $_POST['job_idtr'] ) ) {
			
			
			$card_type = isset( $job_var['card_type'] ) ? $job_var['card_type'] : '';
			$last_four = isset( $job_var['last_four'] ) ? $job_var['last_four'] : '';
			$expire    = isset( $job_var['expire'] ) ? $job_var['expire'] : '';
			$card_type_last_4_exp = $card_type . " " . $last_four  . " " . $expire;
			
			$job_form->add_element( new Element( 'button', [
				'name'  => 'select_payment_profile',
				'value' => 'Select payment',
				'class' => 'label-required select-job-payment-profile width-150px'
			] ));

			$job_form->add_element( new Element( 'text', [
				'label' => '',
				'name'  => 'job_payment_profile',
				'disabled' => 'DISABLED',
				'value' => ( isset( $_POST['job_select_payment'] )  ? $display_card : '' ) . 
						   ( isset( $_POST['job_idtr'] ) ? $card_type_last_4_exp : '' ) .
						   ( isset( $_POST['job_payment_profile'] ) ? $_POST['job_payment_profile'] : '' ) ,
				'class' => 'width-300px label-required'
			] ));

			$job_form->add_element( new Element( 'linebreak', [] ) );
			
			$job_form->add_element( new Element( 'button', [
				'name'  => 'property',
				'value' => 'Select property',
				'class' => 'label-required select-job-property-by-id width-150px'
			] ));
	
			$job_form->add_element( new Element( 'text', [
				'label' => '',
				'name'  => 'job_property_name',
				'disabled' => 'DISABLED',
				'value' => ( isset( $_POST['property_name'] )     ? $_POST['property_name'] 	: '' ) .
						   ( isset( $_POST['job_property_name'] ) ? $_POST['job_property_name'] : '' ) .
						   ( isset( $job_var['property_name'] )   ? $job_var['property_name']   : '' ),
				'class' => 'width-300px label-required'
			] ));

			$job_form->add_element( new Element( 'linebreak', [] ) );
		
			$job_form->add_element( new Element( 'button', [
				'name'  => 'select_service',
				'value' => 'Select service',
				'class' => 'label-required select-job-service-by-id width-150px'
			] ));

			$job_form->add_element( new Element( 'text', [
				'label' => '',
				'name'  => 'job_service',
				'disabled' => 'DISABLED',
				'value' => ( isset( $service['name'] ) ? $service['name'] : '').
						   ( isset( $job_var['service_name'] )   ? $job_var['service_name'] : '') . 
						   ( isset( $_POST['job_service_name'] ) ? $_POST['job_service_name'] 	: '' ),
				'class' => 'width-300px label-required'
			] ));

			$job_form->add_element( new Element( 'linebreak', [] ) );

			$job_form->add_element( new Element( 'text', [
				'label' => 'Price',
				'name'  => 'job_price',
				'value' => ( isset( $service['price'] ) ? $service['price'] : '') . 
						   ( isset( $job_var['price'] ) ? $job_var['price'] : '') . 
						   ( isset( $_POST['job_price'] )   ? $_POST['job_price']   :'' ),
				'class' => 'width-150px label-required float_only'
			] ));

			$job_form->add_element( new Element( 'text', [
				'label' => 'Start',
				'name'  => 'start',
				'id'    => 'startjob',
				'value' => ( isset( $_POST['job_start'] )   ? $_POST['job_start']   :'' ) . 
						   ( isset( $job_var['start_datetime'] ) ? $job_var['start_datetime'] :'' ),
				'class' => 'width-300px label-required'
			] ));

			$job_form->add_element( new Element( 'text', [
				'label' => 'End',
				'name'  => 'end',
				'id'    => 'endjob',
				'value' => ( isset( $_POST['job_end'] )   ? $_POST['job_end']   :'' ) . 
						   ( isset( $job_var['end_datetime'] ) ? $job_var['end_datetime'] :'' ),
				'class' => 'width-300px label-required'
			] ));

			$job_form->add_element( new Element( 'linebreak', [] ) );

			$job_form->add_element( new Element( 'checkbox', [
				'label'   => 'Status',
				'options' => [
					[
						'display' => 'Complete',
						'name'	  => 'complete',
						'value'   => 1,
						'checked' => ( isset( $job_var['complete'] ) && $job_var['complete']  != null ? TRUE : FALSE )	. 
									 ( isset( $_POST['job_complete'] ) && $_POST['job_complete'] == 1 ? TRUE   : FALSE )			
					]
				]
			] ));
		
		}


        $content_addedit = str_replace( '%FORM_CONTENT%',
				App::form_wrapper( 'job_save', [
					'Job Form' => [
						'content' =>  [
							'Job Information' => $job_form->render()	
						]
					],

				] ),
				$content_addedit
			);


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
