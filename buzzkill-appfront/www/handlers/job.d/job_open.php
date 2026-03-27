<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

// Close session writing
	session_write_close();

    if ( isset( $_POST['job_idtr'] ) && isset( $_POST['remove_chemical'] )) {
       
        $delete_job_chemical = new jsonrpc\method( 'job.delete_job_chemical' );
		$delete_job_chemical->param( 'api_token',  $jsonrpc_api_token );
		$delete_job_chemical->param( 'hash',       $_SESSION['user']['hash'] );
		$delete_job_chemical->param( 'job_id',     $_POST['job_idtr'] );
		$delete_job_chemical->param( 'chemical_id',$_POST['chemical_id'] );
		$delete_job_chemical->id = $jsonrpc_client->generate_unique_id();
        $jsonrpc_client->method( $delete_job_chemical );
    }

	if ( isset( $_POST['job_idtr'] ) && isset( $_POST['complete_job'] )) {

		$complete_job = new jsonrpc\method( 'job.complete_job' );
		$complete_job->param( 'api_token', $jsonrpc_api_token );
		$complete_job->param( 'hash',      $_SESSION['user']['hash'] );
		$complete_job->param( 'job_id',    $_POST['job_idtr'] );
		$complete_job->id = $jsonrpc_client->generate_unique_id();
        $jsonrpc_client->method( $complete_job );
		
	}

	if ( isset( $_POST['job_idtr'] ) ) {

		$get_job = new jsonrpc\method( 'job.get' );
		$get_job->param( 'api_token', $jsonrpc_api_token );
		$get_job->param( 'hash',      $_SESSION['user']['hash'] );
		$get_job->param( 'job_id',$_POST['job_idtr'] );
		$get_job->param( 'selected_job', 1 );
		$get_job->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_job );

	}

		$jsonrpc_client->send();

	try {

        $result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
		$job_form      = new Form( $form_templates['main_form'] );
        $chemical_form = new Form( $form_templates['main_form'] );
		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );
        


		if ( isset( $_POST['job_idtr'] ) && $result[ $get_job->id ]['status'] ) {
			$job_var      = $result[ $get_job->id ]['data']['job'][0];
			$job_property = $result[ $get_job->id ]['data']['job_property'][0];

		}

		$first_name    = ( isset( $job_var['first_name'] ) 	  ? $job_var['first_name'] 	  : '');
		$last_name 	   = ( isset( $job_var['last_name'] )  	  ? $job_var['last_name']  	  : '');
		$property_name = ( isset( $job_property['name'] )     ? $job_property['name'] 	  : '');
		$address1 	   = ( isset( $job_property['address1'] ) ? $job_property['address1'] : '');
		$address2 	   = ( isset( $job_property['address2'] ) ? $job_property['address2'] : '');
		$city 	  	   = ( isset( $job_property['city'] ) 	  ? $job_property['city'] 	  : '');
		$state 	  	   = ( isset( $job_property['state'] )	  ? $job_property['state'] 	  : '');
		$zip 	  	   = ( isset( $job_property['zip'] ) 	  ? $job_property['zip'] 	  : '');

//Display Customer details
		$customer_details = <<<HTML
			<table>
				<tr>
				<td style="width:20%"><b>First name:</b> </td>
					<td>$first_name</td>
				</tr>
				<tr>
					<td><b>Last name:</b></td>
					<td>$last_name</td>
				</tr>
			</table>
			<table>
				<tr>
				<td style="width:20%"><b>Property Name:</b></td>
					<td>$property_name</td>
				</tr>
				<tr>
					<td><b>Address 1:</b></td>
					<td>$address1</td>
				</tr>
				<tr>
					<td><b>Address 2:</b></td>
					<td>$address2</td>
				</tr>
				<tr>
					<td><b>City:</b></td>
					<td>$city</td>
				</tr>
				<tr>
					<td><b>State:</b></td>
					<td>$state</td>
				</tr>
				<tr>
					<td><b>Zip:</b></td>
					<td>$zip</td>
				</tr>
			</table>
HTML;
		
		$job_status   = ( isset( $job_var['complete'] ) ? 'Completed' : 'Uncomplete') ;
		$job_assigned = ( isset( $job_var['user_fname'] ) || isset( $job_var['user_fname'] ) ? $job_var['user_fname'] .' '. $job_var['user_lname']  : '');
		$job_service  = ( isset( $job_var['service_name'] )   ? $job_var['service_name']   : '');
		$job_price    = ( isset( $job_var['price'] ) 		  ? $job_var['price'] 		   : '');
		$job_start    = ( isset( $job_var['start_datetime'] ) ? App::format_date( $job_var['start_datetime'] ) :'' );
	
		$job_end   = ( isset( $job_var['end_datetime'])  ? $job_var['end_datetime'] :'' );
		$job_end_0 = ( $job_end == "0000-00-00 00:00:00" ? '0000-00-00 00:00:00' :App::format_date ( $job_end ));

		$job_details = <<<HTML
			<table>
				<tr>
				<td style="width:20%"><b>Status:</b></td>
					<td>$job_status</td>
				</tr>
				<tr>
					<td><b>Assigned:</b></td>
					<td>$job_assigned</td>
				</tr>
				<tr>
					<td><b>Service:</b></td>
					<td>$job_service</td>
				</tr>
				<tr>
					<td><b>Price:</b></td>
					<td>$job_price</td>
				</tr>
				<tr>
					<td><b>Start:</b></td>
					<td>$job_start</td>
				</tr>
				<tr>
					<td><b>End:</b></td>
					<td>$job_end_0</td>
				</tr>
			</table>
HTML;

        $job_form->add_element( new Element( 'hidden', [
			'label' => 'job_id',
			'name'  => 'job_id',
			'value' =>  ( isset( $job_var['job_id'] ) ? $job_var['job_id'] : '' )
		] ));
        
        $chemical_form = new Form( $form_templates['main_form'] );
        $chemical_form->add_element( new Element( 'button', [
            'name'  => 'add_chemical_job',
            'value' => 'Add Chemical',
            'class' => 'label-required add_chemical_job'
        ] ));

		$table_phone = [
			'header' => [
				[
					'value' => 'Phone Number'
				],
				[
					'value' => 'Type'
				],
				[
					'value' => 'SMS Authorize'
				]
			]
		];

		if ( isset( $_POST['job_idtr'] ) && $result[ $get_job->id ]['status'] ) {
	
			$customer_phone_number = $result[ $get_job->id ]['data']['job_customer_phone'];

			foreach ( $customer_phone_number as $phone ) { 

				$table_phone['body'][] = [
					'data'  => [
						[
							'attr'  => 'phone_id',
							'value' => $phone['phone_id']
						]
					],
					'cells' => [
						[
							'value' => $phone['phone_number']
						],
						[
							'value' => $phone['type']
						],
						[
							'value' => ( $phone['is_sms_authorized'] 
								? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
								: App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
							),
						],
					]
				];
			} 
		}

		$table_email = [
			'header' => [
				[
					'value' => 'Email Address'
				],
				[
					'value' => 'Primary'
				]
			]
		];


		if ( isset( $_POST['job_idtr'] ) && $result[ $get_job->id ]['status'] ) {
	
			$customer_email = $result[ $get_job->id ]['data']['job_customer_email'];

			foreach ( $customer_email as $email ) {

				$table_email['body'][] = [
					'data'  => [
						[
							'attr'  => 'email_id',
							'value' => $email['email_id']
						]
					],
					'cells' => [
						[
							'value' => $email['email']
						],

						[
							'value' => ( $email['primary'] 
								? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
								: App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
							),
						]
					]
				];
			}
		}

        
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


        if ( isset( $_POST['job_idtr'] ) && $result[ $get_job->id ]['status'] ) {
	
            $job_chemical = $result[ $get_job->id ]['data']['job_chemical'];

            foreach ( $job_chemical as $chemical ) {

                $chemical_id = $chemical['chemical_id'];
                $remove_edit_chemical = new Form( $form_templates['main_form'] );
               
                $remove_edit_chemical->add_element( new Element( 'button', [
                    'name'  => 'remove_job_chemical_by_id',
                    'value' => 'Remove',
                    'data_id' => $chemical_id,
                    'class' => 'label-required remove_job_chemical_by_id'
                ] ));

                $remove_edit_chemical->add_element( new Element( 'button', [
                    'name'  => 'edit_chemical_job',
                    'value' => 'Edit',
                    'data_id' => $chemical_id,
                    'class' => 'label-required edit_chemical_job'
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
                            'value' => $remove_edit_chemical->render()
                        ]
                    ]
                ];
            }
        }

		
		$tab_customer_phone = App::table_display( $table_phone );
		$tab_customer_email = App::table_display( $table_email );
        $tab_job_chemical 	= App::table_display( $table_chemical );
		
		$open_job_addedit = str_replace('%OPEN_JOB_CUSTOMER_CONTENT%',
				App::form_wrapper( 'open_job_customer', [
					'Customer / Property Form' => [
						'content' => [
							'Customer Details' =>$customer_details . $tab_customer_phone . $tab_customer_email
						]
					],
				] ),
		$open_job_addedit
		);
		  $open_job_addedit = str_replace( '%OPEN_JOB_CONTENT%',
				App::form_wrapper( 'open_job', [
					'Job Form' => [
						'content' =>  [
							'Job Details' =>$job_details . $job_form->render(),
							'Chemical' => $chemical_form->render() . $tab_job_chemical	
						]
					],
				] ),
		$open_job_addedit
		);

		


		echo json_encode( [
			'status'  => 'success',
			'content' => $open_job_addedit 
		] );
		
	} catch ( Exception $e ) {
		error_log( 'DEBUG: ' . $jsonrpc_client->result_raw );

		echo json_encode( [
			'status'  => FALSE,
			'errors' => $jsonrpc_client->result_raw
		] );
	}

?>
