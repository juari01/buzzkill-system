<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

// Close session writing
	session_write_close();
    include( "{$_SERVER['DOCUMENT_ROOT']}/includes/contents/job/jobs.php" );
	include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );
    require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );

	$content = new Job();

	// try {

        if ( !isset( $_POST['task'] ) || isset( $_POST['task'] ) == 'job_select_customer' ) {
            if ( isset( $_POST['i'] ) ) {
                $index = $_POST['i'];
            } else {
                $index = 1;
            }
     
        $select_customer = new jsonrpc\method( 'property.selectcustomer' );
        $select_customer->param( 'api_token', $jsonrpc_api_token );
        $select_customer->param( 'hash',      $_SESSION['user']['hash'] );
        $select_customer->param( 'count',      true );
        $select_customer->param( 'not_zero',   true );
        $select_customer->param( 'limit',      20 );
        $select_customer->param( 'offset',     ( $index - 1 ) * 20 );
        $select_customer->id = $jsonrpc_client->generate_unique_id();
        
        if( isset( $_POST[ 'search' ] )) {
        $select_customer->param( 'search' , $_POST[ 'search' ] );
        }
        
        $jsonrpc_client->method( $select_customer );
        $jsonrpc_client->send();
        
        $result = jsonrpc\client::parse_result( $jsonrpc_client->result );

        if ( $result[ $select_customer->id ][ 'status' ] ) { 
           
            $selectcustomer_form = new Form( $form_templates['main_form'] );

            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => '',
                'name'  => 'job_id',
                'value' => ( isset( $_POST['job_id'] ) ? $_POST['job_id'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
            
            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => 'job_user_id',
                'name'  => 'job_user_id',
                'value' => ( isset( $_POST['job_user_id'] ) ? $_POST['job_user_id'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => 'job_service_id',
                'name'  => 'job_service_id',
                'value' => ( isset( $_POST['job_service_id'] ) ? $_POST['job_service_id'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => 'job_user_name',
                'name'  => 'job_user_name',
                'value' => ( isset( $_POST['job_user_name'] ) ? $_POST['job_user_name'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => 'job_service_name',
                'name'  => 'job_service_name',
                'value' => ( isset( $_POST['job_service_name'] ) ? $_POST['job_service_name'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => 'job_price',
                'name'  => 'job_price',
                'value' => ( isset( $_POST['job_price'] ) ? $_POST['job_price'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => 'job_start',
                'name'  => 'job_start',
                'value' => ( isset( $_POST['job_start'] ) ? $_POST['job_start'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => 'job_end',
                'name'  => 'job_end',
                'value' => ( isset( $_POST['job_end'] ) ? $_POST['job_end'] : '' ),
                'class' => 'width-300px label-required'
            ] ));
    
            $selectcustomer_form->add_element( new Element( 'hidden', [
                'label' => 'job_complete',
                'name'  => 'job_complete',
                'value' => ( isset( $_POST['job_complete'] ) ? $_POST['job_complete'] : '' ),
                'class' => 'width-300px label-required'
            ] ));

            $count 	  	    = $result[ $select_customer->id ][ 'data' ][ 'countresult' ];
            $customers  	= $result[ $select_customer->id ][ 'data' ][ 'customers' ];
            $page_nav 	    = $content->get_pagination( $count, $index );

            $table_customer = $content->get_list_selectcustomer( $customers );

            
            if( isset( $_POST[ 'task' ] ) && isset( $_POST[ 'search' ] ) == 'search' ) {
	
                echo json_encode( array(
                    'status'  => 'success',
                    'content' => array(
                    'table'   => App::table_display( $table_customer ),
                    'pages'   => $page_nav
                    )
                ));
        
            
            
            } else { 
        
               $select_customer_addedit  = str_replace( "%PAGES%", $page_nav, $select_customer_addedit );
               $select_customer_addedit  = str_replace( '%CUSTOMER_CONTENT%' , App::table_display( $table_customer ), $select_customer_addedit );
        
              
               echo json_encode( [
                'status'  => 'success',
                 'content' => $select_customer_addedit . $selectcustomer_form->render()
        
               ] );
            }

        }

        else {

            echo json_encode( [
                'status' => FALSE,
                'errors' => $result[ $select_customer->id ]['message']
            ] );
        }

    }       

?>
