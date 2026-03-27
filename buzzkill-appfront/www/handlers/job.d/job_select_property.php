<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

// Close session writing
	session_write_close();
	
    include( "{$_SERVER['DOCUMENT_ROOT']}/includes/contents/job/jobs.php" );
	include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );
    require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );

	$content = new Job();

	if ( !isset( $_POST['task'] ) || isset( $_POST['task'] ) == 'selectproperty' ) {
		if ( isset( $_POST['i'] ) ) {
			$index = $_POST['i'];
		} else {
			$index = 1;
		}


	$get_property = new jsonrpc\method( 'job.get_link_property' );
	$get_property->param( 'api_token',  	 $jsonrpc_api_token );
	$get_property->param( 'hash',       	 $_SESSION['user']['hash'] );
	$get_property->param( 'job_customer_id', ( isset( $_POST['job_customer_id'] ) ? $_POST['job_customer_id'] : '' ) );
	$get_property->param( 'count',      	 true );
	$get_property->param( 'not_zero',    	 true );
	$get_property->param( 'limit',      	 20 );
	$get_property->param( 'offset',     	 ( $index - 1 ) * 20 );
	$get_property->id = $jsonrpc_client->generate_unique_id();


	if ( isset( $_POST['search'] ) ) {
	$get_property->param( 'search' , $_POST['search'] );
	}

	$jsonrpc_client->method( $get_property );
	$jsonrpc_client->send();

	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( $result[ $get_property->id ]['status'] ) {
		
		$selectproperty_form = new Form( $form_templates['main_form'] );

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => 'profile_id',
			'name'  => 'payment_profile_id',
			'value' => ( isset( $_POST['job_profile_id'] ) ? $_POST['job_profile_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => 'job_adn_profile',
			'name'  => 'job_adn_profile',
			'value' => ( isset( $_POST['job_adn_profile'] ) ? $_POST['job_adn_profile'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
                'label' => 'job_payment_profile',
                'name'  => 'job_payment_profile',
                'value' => ( isset( $_POST['job_payment_profile'] ) ? $_POST['job_payment_profile'] : '' ),
                'class' => 'width-300px label-required'
		] ));
		
		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => '',
			'name'  => 'job_id',
			'value' => ( isset( $_POST['job_id'] ) ? $_POST['job_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => 'job_user_id',
			'name'  => 'job_user_id',
			'value' => ( isset( $_POST['job_user_id'] ) ? $_POST['job_user_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => 'customer',
			'name'  => 'job_customer_id',
			'value' => ( isset( $_POST['job_customer_id'] ) ? $_POST['job_customer_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => 'customer',
			'name'  => 'job_service_id',
			'value' => ( isset( $_POST['job_service_id'] ) ? $_POST['job_service_id'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => 'job_user_name',
			'name'  => 'job_user_name',
			'value' => ( isset( $_POST['job_user_name'] ) ? $_POST['job_user_name'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => '',
			'name'  => 'job_customer_name',
			'value' => ( isset( $_POST['job_customer_name'] ) ? $_POST['job_customer_name'] : '' ),
			'class' => 'width-300px label-required'
		] ));
    
		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => '',
			'name'  => 'job_service_name',
			'value' => ( isset( $_POST['job_service_name'] ) ? $_POST['job_service_name'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => '',
			'name'  => 'job_price',
			'value' => ( isset( $_POST['job_price'] ) ? $_POST['job_price'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => '',
			'name'  => 'job_start',
			'value' => ( isset( $_POST['job_start'] ) ? $_POST['job_start'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => '',
			'name'  => 'job_end',
			'value' => ( isset( $_POST['job_end'] ) ? $_POST['job_end'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		$selectproperty_form->add_element( new Element( 'hidden', [
			'label' => '',
			'name'  => 'job_complete',
			'value' => ( isset( $_POST['job_complete'] ) ? $_POST['job_complete'] : '' ),
			'class' => 'width-300px label-required'
		] ));

		
		$count 	        = $result[ $get_property->id ]['data']['countresult'];
		$properties     = $result[ $get_property->id ]['data']['property'];
		$page_nav       = $content->get_pagination( $count, $index );
		$table_property = $content->get_list_selectproperty( $properties );

	 
	   if ( isset( $_POST[ 'task' ] ) && isset( $_POST['search'] ) == 'search' ) {
	
		echo json_encode( array(
			'status'  => 'success',
			'content' => array(
			'table'   => App::table_display( $table_property ),
			'pages'   => $page_nav
			)
		) );

	} else { 

	$select_property_addedit = str_replace( "%PAGES%", $page_nav, $select_property_addedit );
	$select_property_addedit = str_replace( '%PROPERTY_CONTENT%' , App::table_display( $table_property ), $select_property_addedit );

	   echo json_encode( [
		'status'  => 'success',
		 'content' => $select_property_addedit . $selectproperty_form->render()

	] );
}

	 
	} else {

		echo json_encode( [
			'status' => FALSE,
			'errors' => $result[ $get_property->id ][ 'message' ]
		] );
	}

}

?>
