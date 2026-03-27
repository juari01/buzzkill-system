<?php

use Atlas\Framework\Form;
use Atlas\Framework\Form\Element;

// Close session writing
	session_write_close();

	include( "{$_SERVER['DOCUMENT_ROOT']}/includes/contents/report/report.php" );
	include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/report/html_report.php" );
		
	$content = new report();

	if ( !isset( $_POST['task'] ) || $_POST['task'] == 'index' ) {
		if ( isset( $_POST['i'] ) ) {
			$index = $_POST['i'];
		} else {
			$index = 1;
	}	

	// Retrieve completed unpaid
		$get_job_completed = new jsonrpc\method('report.get_job_completed');
		$get_job_completed->param( 'api_token', $jsonrpc_api_token );
		$get_job_completed->param( 'hash',      $_SESSION['user']['hash'] );
		$get_job_completed->param( 'count',     true );
		$get_job_completed->param( 'not_zero',  true );
		$get_job_completed->param( 'limit',     20 );
		$get_job_completed->param( 'offset',    ( $index - 1 ) * 20 );
		$get_job_completed->param( 'search_job',isset( $_POST['search_job'] ) ? $_POST['search_job'] : NULL );
		$get_job_completed->param( 'start',     isset( $_POST['start'] ) ? $_POST['start'] : NULL );
		$get_job_completed->param( 'end',       isset( $_POST['end'] )   ? $_POST['end']   : NULL );
		$get_job_completed->param( 'user',      isset( $_POST['user'] )  ? $_POST['user']  : NULL );
		$get_job_completed->param( 'click_nav', TRUE );
		$get_job_completed->id = $jsonrpc_client->generate_unique_id();
		if( isset( $_POST['search'] ) ) {
			$get_job_completed->param('search', $_POST['search'] );
		}
		$jsonrpc_client->method( $get_job_completed );
	
		// Retrieve User
		$get_user = new jsonrpc\method( 'report.get_user' );
		$get_user->param( 'api_token',    $jsonrpc_api_token );
		$get_user->param( 'hash',         $_SESSION['user']['hash'] );
		$get_user->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_user );

		$jsonrpc_client->send();

		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		if ( $result[ $get_user->id ]['status'] ) {
			$user_result = $result[ $get_user->id ]['data'];
		}

		$report_form = new Form( $form_templates['main_form'] );
	
		$report_form->add_element( new Element( 'button', [
			'name'  => 'search_job_completed',
			'value' => 'Search',
			'class' => 'label-required search_job_completed width-100px'
		] ));

		if ( $result[ $get_job_completed->id ]['status'] ) { 
			
			$jobs_completed = $result[ $get_job_completed->id ]['data'];
			if ( count($jobs_completed) >= 1 ) {
				$report_form->add_element( new Element( 'button', [
					'name'  => 'export_csv',
					'value' => 'Export to csv',
					'class' => 'label-required export_csv width-120px'
				] ));
			}
		}

		$report_form->add_element( new Element( 'linebreak', [] ) );

		$report_form->add_element( new Element( 'text', [
			'label' => 'Start Date',
			'name'  => 'start_job_completed',
			'id'    => 'start_job_completed',
			'value' => isset( $_POST['start'] ) ? $_POST['start'] : NULL,
			'class' => 'width-300px label-required'
		] ));

		$report_form->add_element( new Element( 'text', [
			'label' => 'End Date',
			'name'  => 'end_job_completed',
			'id'    => 'end_job_completed',
			'value' => isset( $_POST['end'] ) ? $_POST['end'] : NULL,
			'class' => 'width-300px label-required'
		] ));

		$user_option = [[
            'value'   => '0',
            'display' => '[Select User]'
		]];

		if ( !empty( $user_result ) ) {
			foreach ( $user_result as $user ) {
				$user_option[] = [
					'display' => $user['first_name'] . ' ' . $user['last_name'],
					'name'    => 'user_name',
					'value'   => $user['user_id']
				];
			}
		}
        
        $report_form->add_element( new Element( 'select', [
        'label'    => '',
        'name' 	   => 'user',
        'selected' => isset( $_POST['user'] ) ? $_POST['user'] : NULL,
        'options'  => $user_option,
        'class'    => 'width-300px label-required',
        'params'   => '{allow_single_deselect: true}'
		] ));

		$table_completed = [
			'header' => [
				[
					'value' => 'Customer Name'
				],
				[
					'value' => 'Property Name'
				],
				[
					'value' => 'Service'
				],
				[
					'value' => 'Price'
				],
				[
					'value' => 'Start Date Time'
				],
				[
					'value' => 'End Date Time'
				],
				[
					'value' => 'Date Completed'
				]
			]
		];

		$content_index = str_replace( '%FORM_CONTENT%',
			App::form_wrapper( 'report_save', [
				'Report Form' => [
					'content' =>  [
						'Jobs Completed' => $report_form->render()
					]
				],
			] ),
			$content_index

		);

		if ( $result[ $get_job_completed->id ]['status'] ) { 
			
			// $count = $result[ $get_job_completed->id ]['data']['countresult'];
			$jobs_completed = $result[ $get_job_completed->id ]['data'];
			$page_nav = $content->get_pagination( 1, $index );
			$table_jobs_completed  = $content->get_list( $jobs_completed );
			
			if ( isset( $_POST['task'] ) && $_POST['task'] == 'index' ) {
				echo json_encode([
					'status'  => 'success',
					'content' => [
					'table'   => App::table_display( $table_jobs_completed ),
					'pages'   => $page_nav
					]
				]);

			} else {

		
			$content_index = str_replace( "%PAGES%", $page_nav, $content_index );
			$content_index   = str_replace('%TABLE_REPORT_COMPLETED%', App::table_display( $table_jobs_completed ), $content_index );
			
			echo json_encode( [
				'status'  => 'success',
				'content' => $content_index
			] );
		
			}
		} else {

			echo json_encode( [
				'status' => FALSE,
				'errors' => $result[ $get_job_completed->id ]['message']
			] );
		}

	}
?>
