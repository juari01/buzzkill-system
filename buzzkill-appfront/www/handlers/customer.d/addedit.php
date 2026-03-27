<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

// Close session writing
	session_write_close();

	if ( isset( $_POST['customer_id'] ) ) {

		$get_customer = new jsonrpc\method( 'customer.get' );
		$get_customer->param( 'api_token',  $jsonrpc_api_token );
		$get_customer->param( 'hash',       $_SESSION['user']['hash'] );
		$get_customer->param( 'customer_id',$_POST['customer_id'] );
		$get_customer->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_customer );
	}

	if ( isset( $_POST['addlinkproperty'] ) && isset( $_POST['property_id'] ) ) {

		$add_link_customer = new jsonrpc\method( 'customer.add_linkproperty' );
		$add_link_customer->param( 'api_token', $jsonrpc_api_token );
		$add_link_customer->param( 'hash',      $_SESSION['user']['hash'] );
		$add_link_customer->param( 'addxrefcustomer_id',  $_POST['customer_id'] ); 
		$add_link_customer->param( 'addxrefproperty_id',  $_POST['property_id'] );
		$add_link_customer->id = $jsonrpc_client->generate_unique_id();

		$jsonrpc_client->method( $add_link_customer );
	}


	if ( isset( $_POST['address_id'] ) && isset( $_POST['delete_address'] ) ) {
		
		$delete_link_address = new jsonrpc\method( 'customer.delete_link_address' );
		$delete_link_address->param( 'api_token', $jsonrpc_api_token );
		$delete_link_address->param( 'hash',      $_SESSION['user']['hash'] );
		$delete_link_address->param( 'xref_customer_id',  $_POST['customer_id'] );
		$delete_link_address->param( 'xref_address_id',  $_POST['address_id'] );
		$delete_link_address->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $delete_link_address );
	}
	
	if ( isset( $_POST['email_id'] ) && isset( $_POST['delete_email'] ) ) {
	
			$delete_link_email = new jsonrpc\method( 'customer.delete_link_email' );
			$delete_link_email->param( 'api_token', $jsonrpc_api_token );
			$delete_link_email->param( 'hash',      $_SESSION['user']['hash'] );
			$delete_link_email->param( 'xref_customer_id',  $_POST['customer_id'] );
			$delete_link_email->param( 'xref_email_id',  $_POST['email_id'] );
			$delete_link_email->id = $jsonrpc_client->generate_unique_id();
			$jsonrpc_client->method( $delete_link_email );
	}
	
	if ( isset( $_POST['phone_id'] ) && isset( $_POST['delete_phone'] ) ) {
	
			$delete_link_phone = new jsonrpc\method( 'customer.delete_link_phone' );
			$delete_link_phone->param( 'api_token', $jsonrpc_api_token );
			$delete_link_phone->param( 'hash',      $_SESSION['user']['hash'] );
			$delete_link_phone->param( 'xref_customer_id',  $_POST['customer_id'] );
			$delete_link_phone->param( 'xref_phone_id',  $_POST['phone_id'] );
			$delete_link_phone->id = $jsonrpc_client->generate_unique_id();
			$jsonrpc_client->method( $delete_link_phone );
	}

	if ( isset( $_POST['property_id'] ) && isset( $_POST['delete'] ) ) {
	
		$delete_link_property = new jsonrpc\method( 'customer.delete_linkproperty' );
		$delete_link_property->param( 'api_token', $jsonrpc_api_token );
		$delete_link_property->param( 'hash',      $_SESSION['user']['hash'] );
		$delete_link_property->param( 'xrefcustomer_id',  $_POST['customer_id'] );
		$delete_link_property->param( 'xrefproperty_id',  $_POST['property_id'] );
		$delete_link_property->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $delete_link_property );
	}

	if ( isset( $_POST['subscription_id'] ) && isset( $_POST['delete_subscription'] ) ) {
	
		$delete_subscription = new jsonrpc\method( 'customer.delete_subscription' );
		$delete_subscription->param( 'api_token', $jsonrpc_api_token );
		$delete_subscription->param( 'hash', $_SESSION['user']['hash'] );
		$delete_subscription->param( 'xref_customer_id', $_POST['customer_id'] );
		$delete_subscription->param( 'xref_subscription_id', $_POST['subscription_id'] );
		$delete_subscription->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $delete_subscription );
	}

	if ( isset( $_POST['customer_id'] ) && isset( $_POST['make_defualt'] ) ) {
		
		$payment_profile_default = new jsonrpc\method( 'customer.payment_profile_default' );
		$payment_profile_default->param( 'api_token', $jsonrpc_api_token );
		$payment_profile_default->param( 'hash',      $_SESSION['user']['hash'] );
		$payment_profile_default->param( 'profile_id',  $_POST['profile_id'] );
		$payment_profile_default->param( 'customer_id', $_POST['customer_id'] );
		$payment_profile_default->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $payment_profile_default );
	}
		$get_address = new jsonrpc\method( 'customer.get_customer_address' );
		$get_address->param( 'api_token',  $jsonrpc_api_token );
		$get_address->param( 'hash',       $_SESSION['user']['hash'] );
		$get_address->param( 'customer_id',isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$get_address->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_address );

		$get_email = new jsonrpc\method( 'customer.get_email' );
		$get_email->param( 'api_token',  $jsonrpc_api_token );
		$get_email->param( 'hash',       $_SESSION['user']['hash'] );
		$get_email->param( 'customer_id', isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$get_email->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_email );

		$get_note = new jsonrpc\method( 'customer.get_notes' );
		$get_note->param( 'api_token',  $jsonrpc_api_token );
		$get_note->param( 'hash',       $_SESSION['user']['hash'] );
		$get_note->param( 'customer_id', isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$get_note->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_note );

		$get_phone = new jsonrpc\method( 'customer.get_phone_number' );
		$get_phone->param( 'api_token',  $jsonrpc_api_token );
		$get_phone->param( 'hash',       $_SESSION['user']['hash'] );
		$get_phone->param( 'customer_id', isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$get_phone->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_phone );

		$get_property = new jsonrpc\method( 'customer.get_linkproperty' );
		$get_property->param( 'api_token', $jsonrpc_api_token );
		$get_property->param( 'hash',      $_SESSION['user']['hash'] );
		$get_property->param( 'linkcustomer_id', isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$get_property->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_property );

		$get_subscription = new jsonrpc\method( 'customer.get_subscription' );
		$get_subscription->param( 'api_token', $jsonrpc_api_token );
		$get_subscription->param( 'hash',      $_SESSION['user']['hash'] );
		$get_subscription->param( 'customer_id', isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$get_subscription->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_subscription );

		$get_profile = new jsonrpc\method( 'customer.get_profile' );
		$get_profile->param( 'api_token', $jsonrpc_api_token );
		$get_profile->param( 'hash',      $_SESSION['user']['hash'] );
		$get_profile->param( 'customer_id', isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$get_profile->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_profile );

		$get_payment_profile = new jsonrpc\method( 'customer.get_payment_profile' );
		$get_payment_profile->param( 'api_token', $jsonrpc_api_token );
		$get_payment_profile->param( 'hash',      $_SESSION['user']['hash'] );
		$get_payment_profile->param( 'customer_id', isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$get_payment_profile->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_payment_profile );

	if ( isset( $_POST['customer_id'] ) ) {
	
		$folder_list = new jsonrpc\method( 'customer.customer_folder_list' );
		$folder_list->param( 'api_token', $jsonrpc_api_token );
		$folder_list->param( 'hash',      $_SESSION['user']['hash'] );
		$folder_list->param( 'customer_id', isset( $_POST['customer_id'] ) ? $_POST['customer_id'] : NULL );
		$folder_list->param( 'dstfolder_id', isset( $_POST['dstfolder_id'] ) ? $_POST['dstfolder_id'] : 0 );
		$folder_list->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $folder_list );
	}

// Send request to JSON-RPC
	$jsonrpc_client->send();


	try {

		$customer_folder_id = 0;
		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/customer/comaddeditlink.php" );
		require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
		$customer_form = new Form( $form_templates['main_form'] );
		$flagnote_form = new Form( $form_templates['main_form'] );
		$payment_form  = new Form( $form_templates['main_form'] );
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

	
		if ( isset( $_POST['customer_id'] ) && $result[ $get_profile->id ]['status'] ) {

			if ( $result[ $get_payment_profile->id ]['status'] ) { 

				$payments = $result[ $get_payment_profile->id ]['data'];

				$table_payment_profile = [
					'header' => [
						[
							'value' => 'Payment ID'
						],
						[
							'value' => 'Type'
						],
						[
							'value' => 'Last four'
						],			
						[
							'value' => 'Expire'
						],	
						[
							'value' => 'Card type'
						],	
						[
							'value' => 'Default'
						],	
						[
							'value' => 'Action'
						]
					]
				];
				
				foreach ( $payments as $payment ) { 

					$payment_id   	   	  = $payment['adn_paymentprofileid'];
					$payment_type 	   	  = $payment['type'];
					$payment_last_four 	  = $payment['last_four'];
					$payment_expire	   	  = $payment['expire'];
					$card_type	   	      = $payment['card_type'];
					$payment_default	  = $payment['is_default'];

					$edit_payment     = new Form( $form_templates['main_form'] );
					$default_payment  = new Form( $form_templates['main_form'] );

					$edit_payment->add_element( new Element( 'button', [
							'name'  => '',
							'value' => 'Edit',
							'data_id' => $payment_id,
							'class' => 'label-required edit-payment-by-id'
					] ));

					$default_payment->add_element( new Element( 'button', [
							'name'  => '',
							'value' => 'Make Default',
							'data_id' => $payment_id,
							'class' => 'label-required default-payment-by-id'
					] ));

					$make_default = ( $payment_default == '1' ? '' : $default_payment->render() );

					$table_payment_profile['body'][] = [
						'data'  => [
							[
								'attr'  => 'adn_payment_id',
								'value' => $payment_id
							]
						],
						'cells' => [
			
							[
								'value' => $payment_id
							],
							[
								'value' => $payment_type
							],
							[
								'value' => $payment_last_four
							],
							[
								'value' => $payment_expire
							],
							[
								'value' => $card_type
							],
							[
								'value' => ( $payment_default == '1' 
									? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
									: App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
									),
							],
							[
								'value' => $edit_payment->render() . $make_default
							]
						]
					];

				}
			}	

			$profile = $result[ $get_profile->id ]['data'];

			$profile_id = $profile['adn_profileid'];
		
			$payment_form->add_element( new Element('hidden', [
				'label' => 'Profile ID',
				'name'  => 'profile_id',
				'value' => $profile_id,
				'class' => 'width-300px label-required'
			] ));

			$content_index = str_replace(
				'%PROFILE_ID%',
				 $profile_id,
				 $content_index . $payment_form->render()
			);

			$content_index = str_replace(
				'%TABLE_PAYMENT_PROFILE%',
				 App::table_display( $table_payment_profile ),
				 $content_index 
			);
		}
	
		if ( isset( $_POST['customer_id'] ) && $result[ $get_customer->id ]['status'] ) {

			$customers = $result[ $get_customer->id ]['data'];

			foreach ( $customers as $customer ) { 

				$customer_firstname = $customer['first_name'];
				$customer_lastname  = $customer['last_name'];
				$customer_remarks   = $customer['remarks'];
				$customer_flagnote  = $customer['flag_note'];
				$customer_id   	    = $customer['customer_id'];
				$customer_zone_id   = $customer['zone_id'];
				$customer_zone_name = $customer['zone_name'];
				$customer_folder_id = $customer['folder_id'];

			}	

			$customer_form->add_element( new Element( 'hidden', [
				'name'  => 'customer_id',
				'value' => $customer_id
			] ));

			$customer_form->add_element( new Element( 'hidden', [
				'name'  => 'folder_id',
				'value' => $customer_folder_id
			] ));
			$customer_form->add_element( new Element( 'hidden', [
				'name'  => 'zone_id',
				'value' => $customer_zone_id
			] ));

		}

		
		$customer_form->add_element( new Element( 'text', [
			'label' => 'First Name',
			'name'  => 'first_name',
			'value' => ( isset( $_POST['customer_id'] ) ? $customer_firstname : '' ),
			'class' => 'width-300px label-required'
		] ) );

		$customer_form->add_element( new Element( 'text', [
			'label' => 'Last Name',
			'name'  => 'last_name',
			'value' => ( isset( $_POST['customer_id'] ) ? $customer_lastname : '' ),
			'class' => 'width-300px label-required'
		] ) );
		
		$customer_form->add_element( new Element('linebreak', [] ) );

		if ( isset( $_POST['customer_id'] ) ) {

			$customer_form->add_element( new Element('linebreak', [] ) );
			$customer_form->add_element( new Element('button',    [
				'name'  => 'selectzone',
				'value' => ' Select Zone ',
				'class' => 'label-required select_zone'
			] ) );

			$customer_form->add_element( new Element('text', [
				'label'    => '',
				'name'     => 'zone_customer',
				'disabled' => 'DISABLED',
				'value'    => ( isset( $_POST['customer_id'] ) ? $customer_zone_name : '' ),
				'class'    => 'label-required'
			] ) );
		
			$customer_form->add_element( new Element( 'linebreak', [] ) );

			$customer_form->add_element( new Element( 'button', [
				'name'  => 'edit_remarks',
				'value' => 'Edit Remarks',
				'class' => 'label-required edit_remarks'
			] ) );

			$remarks = str_replace( "\n", '<br>', ( isset( $_POST['customer_id'] ) ? $customer_remarks : '' )) ;
				
			$remark = <<<HTML
			<span class="label"><b>Remarks</b></span>
			<hr width="50%" />
			<p> $remarks </p>
HTML;

			$flagnote_form->add_element( new Element('linebreak', []) );
			$flagnote_form->add_element( new Element('linebreak', []) );
			$flagnote_form->add_element( new Element( 'button', [
				'name'  => 'edit_flag_note',
				'value' => 'Edit Flag Notes',
				'class' => 'label-required edit_flag_note'
			]) );

			$flagnote_form->add_element( new Element( 'linebreak', [] ) );

			$flagnote = str_replace( "\n", '<br>', ( isset( $_POST['customer_id'] ) ? $customer_flagnote : '' )) ;
			$flagnote = <<<HTML
			<span class="label"><b>Flag Notes</b></span>
			<hr width="50%" />
			<p> $flagnote </p>
HTML;

	}
		$customer_form->add_element( new Element( 'linebreak', [] ) );

		$address_form = new Form( $form_templates['main_form'] );
		$address_form->add_element( new Element( 'button', [
			'name'  => 'add-address-customer',
			'value' => 'Add Address',
			'class' => 'label-required add-address-customer'
		] ));

		$note_form = new Form( $form_templates['main_form'] );
		$note_form->add_element( new Element( 'button', [
			'name'  => 'Add Note',
			'value' => 'Add Note',
			'class' => 'label-required add-note-customer'
		] ));

		$email_form = new Form( $form_templates['main_form'] );
		$email_form->add_element( new Element( 'button', [
			'name'  => 'add-email-customer',
			'value' => 'Add Email',
			'class' => 'label-required add-email-customer'
		] ));

		$phone_form = new Form( $form_templates['main_form'] );
		$phone_form->add_element( new Element( 'button', [
			'name'  => 'add-phone-customer',
			'value' => 'Add Phone Number',
			'class' => 'label-required add-phone-customer'
		] ));

		$table_address = [
			'header' => [
				[
					'value' => 'Address 1'
				],
				[
					'value' => 'Address 2'
				],
				[
					'value' => 'City'
				],
				[
					'value' => 'State'
				],
				[
					'value' => 'Zip'
				],
				[
					'value' => 'Type'
				],
				[
					'value' => 'Action'
				],
			]
		];

		$table_property = [
			'header' => [
				[
					'value' => 'Property Name'
				],
				[
					'value' => 'Address 1'
				],
				[
					'value' => 'Address 2'
				],
				[
					'value' => 'City'
				],
				[
					'value' => 'State'
				],
				[
					'value' => 'Zip'
				],
				[
					'value' => 'Action'
				],
				[
					'value' => 'Make'
				]
			]
		]; 

		$table_subscription_day = [
			'header' => [
				[
					'value' => 'Subscription'
				],
				[
					'value' => 'Property'
				],
				[
					'value' => 'Unit'
				],
				[
					'value' => 'Price'
				],
				[
					'value' => 'Active'
				],		
				[
					'value' => 'Action'
				]			
			]
		];
		
		$table_subscription_week = [
			'header' => [
				[
					'value' => 'Subscription'
				],
				[
					'value' => 'Property'
				],
				[
					'value' => 'Unit'
				],
				[
					'value' => 'Price'
				],
				[
					'value' => 'Start day'
				],
				[
					'value' => 'End day'
				],
				[
					'value' => 'Active'
				],
				[
					'value' => 'Action'
				]	
						
			]
		];

		$table_subscription_month = [
			'header' => [
				[
					'value' => 'Subscription'
				],
				[
					'value' => 'Property'
				],
				[
					'value' => 'Unit'
				],
				[
					'value' => 'Price'
				],
				[
					'value' => 'Start date'
				],
				[
					'value' => 'End date'
				],
				[
					'value' => 'Active'
				],
				[
					'value' => 'Action'
				]			
			]
		];

		$table_subscription_year = [
			'header' => [
				[
					'value' => 'Subscription'
				],
				[
					'value' => 'Property'
				],
				[
					'value' => 'Unit'
				],
				[
					'value' => 'Price'
				],
				[
					'value' => 'Start Month'
				],
				[
					'value' => 'End Month'
				],
				[
					'value' => 'Active'
				],
				[
					'value' => 'Action'
				]		
			]
		];


		$table_notes = [
			'header' => [
				[
					'value' => 'Created'
				],
				[
					'value' => 'User'
				],
				[
					'value' => 'Note'
				],
				// [
				// 	'value' => 'Action'
				// ],
			]
		];

		$table_email = [
			'header' => [
				[
					'value' => 'Email Address'
				],
				[
					'value' => 'Primary'
				],
				[
					'value' => 'Action'
				],
			]
		];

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
				],
				[
					'value' => 'Action'
				],
			]
		];

		if (  $result[ $get_note->id ]['status'] ) {

			foreach ( $result[ $get_note->id ]['data'] as $note ) {
				$note_id = $note['note_id'];

				$edit_note = new Form( $form_templates['main_form'] );
				
				// $edit_note->add_element( new Element( 'button', [
				// 	'name'  => $note_id,
				// 	'value' => 'Edit',
				// 	'data_id' => $note_id,
				// 	'class' => 'label-required edit-note-by-id'
				// ] ));

				$table_notes['body'][] = [
					'data'  => [
						[
							'attr'  => 'note_id',
							'value' => $note['note_id']
						]
					],
					'cells' => [
		
						[
							'value' => $note['created']
						],
						[
							'value' => $note['first_name']
						],
						[
							'value' => $note['note']
						]
						// ,
						// [				
						// 	'value' => $edit_note->render()
						// ],
					]
				];


			}
		}

		
		if ( isset( $_POST['customer_id'] ) && $result[ $get_address->id ]['status'] ) {

			$customer_address = $result[ $get_address->id ]['data'];
			
			foreach ( $customer_address as $address ) {

				$address_id = $address['address_id'];
				$edit_address = new Form( $form_templates['main_form'] );
				$edit_address->add_element( new Element( 'button', [
					'name'  => 'edit-address-by-id',
					'value' => 'Edit',
					'data_id' => $address_id,
					'class' => 'label-required edit-address-by-id'
				] ));

				$delete_address = new Form( $form_templates['main_form'] );
				$delete_address->add_element( new Element( 'button', [
					'name'  => 'delete-address-by-id',
					'value' => 'Delete',
					'data_id' => $address_id,
					'class' => 'label-required delete-address-by-id'
				] ));

				$table_address['body'][] = [
					'data'  => [
						[
							'attr'  => 'address_id',
							'value' => $address['address_id']
						]
					],
					'cells' => [
						[
							'value' => $address['address1']
						],
						[
							'value' => $address['address2']
						],
						[
							'value' => $address['city']
						],
						[
							'value' => $address['state']
						],
						[
							'value' => $address['zip']
						],
						[
							'value' => $address['type']
						],
						[				
							 'value' =>$edit_address->render() . $delete_address->render()
						],
					]
				];
			}
		}


		if (  $result[ $get_email->id ]['status'] ) {


			foreach ( $result[ $get_email->id ]['data'] as $email ) {
				
				$email_id = $email['email_id'];
				$edit_email = new Form( $form_templates['main_form'] );
				$edit_email->add_element( new Element( 'button', [
					'name'  => $email,
					'value' => 'Edit',
					'data_id' => $email_id,
					'class' => 'label-required edit-email-by-id'
				] ));

				$delete_email = new Form( $form_templates['main_form'] );
				$delete_email->add_element( new Element( 'button', [
					'name'  => 'delete-email-by-id',
					'value' => 'Delete',
					'data_id' => $email_id,
					'class' => 'label-required delete-email-by-id'
				] ));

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
						],
						[				
							'value' => $edit_email->render() . $delete_email->render()
						],
					]
				];

			}

			if (  $result[ $get_phone->id ]['status'] ) {
				
				$customer_phone_number = $result[ $get_phone->id ]['data'];

				foreach ( $customer_phone_number as $phone ) { 
						
					$phone_id = $phone['phone_id'];
					$edit_phone = new Form( $form_templates['main_form'] );
					$edit_phone->add_element( new Element( 'button', [
						'name'  => 'edit-phone-by-id',
						'value' => 'Edit',
						'data_id' => $phone_id,
						'class' => 'label-required edit-phone-by-id'
					] ));

					$delete_phone = new Form( $form_templates['main_form'] );
					$delete_phone->add_element( new Element( 'button', [
						'name'  => 'delete-phone-by-id',
						'value' => 'Delete',
						'data_id' => $phone_id,
						'class' => 'label-required delete-phone-by-id'
					] ));

					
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
							[				
								'value' => $edit_phone->render() . $delete_phone->render()
							],
						]
					];	
				}
			}
		
		}
	
		if ( $result[ $get_property->id ]['status'] ) {

	
			foreach ( $result[ $get_property->id ]['data'] as $property ) {
				$property_id = $property['property_id'];
				$property_name = $property['name'];


				$link_customer = new Form( $form_templates['main_form'] );
				$link_customer->add_element( new Element( 'button', [
					'name'  => $property_name,
					'value' => 'Remove',
					'data_id' => $property_id,
					'class' => 'label-required remove-property-by-id'
				] ));

				$make_mailing_billing = new Form( $form_templates['main_form'] );
				$make_mailing_billing->add_element( new Element( 'button', [
					'name'  => 'make-mailing',
					'value' => 'Mailing',
					'data_id' => $property_id,
					'class' => 'label-required make-mailing'
				] ));
				$make_mailing_billing->add_element( new Element( 'button', [
					'name'  => 'make-billing',
					'value' => 'Billing',
					'data_id' => $property_id,
					'class' => 'label-required make-billing'
				] ));
			
				$table_property['body'][] = [
					'data'  => [
						[
							'attr'  => 'property_id',
							'value' => $property['property_id']
						]
					],
					'cells' => [
		
						[
							'value' => $property['name']
						],
						[
							'value' => $property['address1']
						],
						[
							'value' => $property['address2']
						],
						[
							'value' => $property['city']
						],
						[
							'value' => $property['state']
						],
						[
							'value' => $property['zip']
						],
						[
							
							'value' => $link_customer->render()
						],
						[
							
							'value' => $make_mailing_billing->render()
						],
					]
				];


			}

	
			$content_index = str_replace(
				'%TABLE_CONTENT%',
				 App::table_display( $table_property ),
				$content_index
			);
			

		} 

//Subscription data
		if ( $result[ $get_subscription->id ]['status'] ) {

			$list_subscriptions_d = $result[ $get_subscription->id ]['data']['subscription_rows_d'];
			$list_subscriptions_w = $result[ $get_subscription->id ]['data']['subscription_rows_w'];
			$list_subscriptions_m = $result[ $get_subscription->id ]['data']['subscription_rows_m'];
			$list_subscriptions_y = $result[ $get_subscription->id ]['data']['subscription_rows_y'];
			
//Day table			
			foreach ( $list_subscriptions_d as $subscription ) {

			$subscription_edit_day = new Form( $form_templates['main_form'] );
			$subscription_edit_day->add_element( new Element( 'button', [
				'value' => 'Edit',
				'data_id' => $subscription['subscription_id'],
				'class' => 'label-required edit-subscription_day'
			] ));
			
			$subscription_delete = new Form( $form_templates['main_form'] );
			$subscription_delete->add_element( new Element( 'button', [
				'value' => 'Delete',
				'data_id' => $subscription['subscription_id'],
				'class' => 'label-required delete-subscription_day'
			] ));

					
			$table_subscription_day['body'][] = [
				'data'  => [
					[
						'attr'  => 'subscription_id',
						'value' => $subscription['subscription_id']
					]
				],
				'cells' => [
	
					[
						'value' => $subscription['name']
					],
					[
						'value' => $subscription['property_name']
					],
					[
						'value' => get_unit( $subscription['unit'] )
					],
					[
						'value' => $subscription['price']
					],
					[
						'value' => ( $subscription['active'] 
							? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
							: App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
						)
					],
					[
						'value' => $subscription_edit_day ->render() . $subscription_delete ->render()
					]
				]
			];			
			}
//Week table	
			foreach ( $list_subscriptions_w as $subscription ) {

			$subscription_edit_week = new Form( $form_templates['main_form'] );
			$subscription_edit_week->add_element( new Element( 'button', [
				'value' => 'Edit',
				'data_id' => $subscription['subscription_id'],
				'class' => 'label-required edit-subscription_week'
			] ));
			
			$subscription_delete_week = new Form( $form_templates['main_form'] );
			$subscription_delete_week->add_element( new Element( 'button', [
				'value' => 'Delete',
				'data_id' => $subscription['subscription_id'],
				'class' => 'label-required delete-subscription_week'
			] ));

			$table_subscription_week['body'][] = [
				'data'  => [
					[
						'attr'  => 'subscription_id',
						'value' => $subscription['subscription_id']
					]
				],
				'cells' => [
	
					[
						'value' => $subscription['name']
					],
					[
						'value' => $subscription['property_name']
					],
					[
						'value' => get_unit( $subscription['unit'] )
					],
					[
						'value' => $subscription['price']
					],
					[
						'value' => get_days( $subscription['start_day'] )
					],
					[
						'value' => get_days( $subscription['end_day'] )
					],
					[
						'value' => ( $subscription['active'] 
							? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
							: App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
						)
					],
					[
						'value' => $subscription_edit_week ->render() . $subscription_delete_week ->render()
					]
				]
			];
			}
//Month table	
			foreach ( $list_subscriptions_m as $subscription ) {

			$subscription_edit_month = new Form( $form_templates['main_form'] );
			$subscription_edit_month->add_element( new Element( 'button', [
				'value' => 'Edit',
				'data_id' => $subscription['subscription_id'],
				'class' => 'label-required edit-subscription_month'
			] ));
			
			$subscription_delete_month = new Form( $form_templates['main_form'] );
			$subscription_delete_month->add_element( new Element( 'button', [
				'value' => 'Delete',
				'data_id' => $subscription['subscription_id'],
				'class' => 'label-required delete-subscription_month'
			] ));
						
			$table_subscription_month['body'][] = [
				'data'  => [
					[
						'attr'  => 'subscription_id',
						'value' => $subscription['subscription_id']
					]
				],
				'cells' => [
	
					[
						'value' => $subscription['name']
					],
					[
						'value' => $subscription['property_name']
					],
					[
						'value' => get_unit( $subscription['unit'] )
					],
					[
						'value' => $subscription['price']
					],
					[
						'value' => ( $subscription['start_date'] != null ? $subscription['start_date'] . date("S", mktime(0, 0, 0, 0, $subscription['start_date'], 0)) : '')
					],
					[
						'value' => ( $subscription['end_date'] !=  null ? $subscription['end_date'] . date("S", mktime(0, 0, 0, 0, $subscription['end_date'], 0)) : '')
					],
					[
						'value' => ( $subscription['active'] 
							? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
							: App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
						)
					],
					[
						'value' => $subscription_edit_month ->render() . $subscription_delete_month ->render()
					]
				]
			];
			}
//Year table	
			foreach ( $list_subscriptions_y as $subscription ) {

			$subscription_edit_year = new Form( $form_templates['main_form'] );
			$subscription_edit_year->add_element( new Element( 'button', [
				'value' => 'Edit',
				'data_id' => $subscription['subscription_id'],
				'class' => 'label-required edit-subscription_year'
			] ));
			
			$subscription_delete_year = new Form( $form_templates['main_form'] );
			$subscription_delete_year->add_element( new Element( 'button', [
				'value' => 'Delete',
				'data_id' => $subscription['subscription_id'],
				'class' => 'label-required delete-subscription_year'
			] ));
							
				$table_subscription_year['body'][] = [
					'data'  => [
						[
							'attr'  => 'subscription_id',
							'value' => $subscription['subscription_id']
						]
					],
					'cells' => [
		
						[
							'value' => $subscription['name']
						],
						[
							'value' => $subscription['property_name']
						],
						[
							'value' => get_unit( $subscription['unit'] )
						],
						[
							'value' => $subscription['price']
						],
						[
							'value' => get_month( $subscription['start_month'] )
						],
						[
							'value' => get_month( $subscription['end_month'] )
						],
						[
							'value' => ( $subscription['active'] 
								? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
								: App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
							)
						],
						[
							'value' => $subscription_edit_year ->render() . $subscription_delete_year ->render()
						]
					]
				];
		
			}

//DISPLAY DAY SUBSCRIPTION
		$content_index = str_replace(
			'%SUBCRIPTION_LIST_D%',
			count( $list_subscriptions_d ) > 0  ? App::table_display( $table_subscription_day )   : '',
			$content_index
		);
//DISPLAY WEEK SUBSCRIPTION
		$content_index = str_replace(
			'%SUBCRIPTION_LIST_W%',
			count( $list_subscriptions_w ) > 0  ? App::table_display( $table_subscription_week )  : '',
			$content_index
		);
//DISPLAY MONTH SUBSCRIPTION
		$content_index = str_replace(
			'%SUBCRIPTION_LIST_M%',
			count( $list_subscriptions_m ) > 0  ? App::table_display( $table_subscription_month ) : '', 
			$content_index
		);
//DISPLAY YEAR SUBSCRIPTION
		$content_index = str_replace(
			'%SUBCRIPTION_LIST_Y%',
			count( $list_subscriptions_y ) > 0  ? App::table_display( $table_subscription_year )  : '', 
			$content_index
		);
		
		}

		$table_file = [
			'header' => [
				[
					'value' => '',
					'attr'  => [
						'style' => 'width: 36px;',
					]
				],
				[
					'value' => 'Name'
				],
				[
					'value' => 'Updated',
					'attr'  => [
						'style' => 'width: 200px;',
					]
				],
				[
					'value' => 'Size',
					'attr'  => [
						'style' => 'width: 100px;',
					]
				]
			]
		];

	if ( isset( $_POST['customer_id'] )) {
		if ( $result[ $folder_list->id ]['status'] ) {

		$breadcrumbs = $result[ $folder_list->id ]['data']['breadcrumbs'];
		$folders 	 = $result[ $folder_list->id ]['data']['folders'];
		$files 	     = $result[ $folder_list->id ]['data']['files'];

//FOLDERS
		foreach ( $folders as $folder ) {

			$folder_access = explode( ',', $folder['folder_access'] );

			$table_file['body'][] = [
					'attr'  => [
						'id'        => "folder_id_{$folder['folder_id']}",
						'class'     => 'folder ' . ( in_array( 'R', $folder_access ) ? '' : 'grayed' ),
						'draggable' => 'true'
					],
					'data'  => [
						[
							'attr'  => 'folderid',
							'value' => $folder['folder_id']
						],
						[
							'attr'  => 'delete',
							'value' => ( in_array( 'D', $folder_access ) ? true : false )
						],
					],
					'cells' => [
						[
							'value' => App::image_display( [ 
								'src' => in_array( 'R', $folder_access ) ? '/images/icon_folder-small.png' : '/images/icon_folder-small-gray.png', 
								'alt' => 'Folder', 
								'attr' => [
									'id' => "folder_image_{$folder['folder_id']}"
								] ] ),
							'attr'  => [
								'style' => 'text-align: center;',
							]
						],
						[
							'value' => $folder['name']
						],
						[
							'value' => ( $folder['updated'] )
						],
						[
							'value' => ''
						],
					]
				];
		}

//FILES
			if ( !empty( $files ) ) {
				foreach ( $files as $file ) {
	
					$file_access = explode( ',', $file['file_access'] );
	
					$table_file['body'][] = [
						'attr'  => [
							'id'        => "file_id_{$file['file_id']}",
							'class'     => 'file ' . ( in_array( 'R', $file_access ) ? '' : 'grayed' ),
							'draggable' => 'true'
						],
						'data'  => [
										[
								'attr'  => 'filename',
								'value' => trim( $file['name'] )
							],
										[
								'attr'  => 'folderid',
								'value' => $file['folder_id']
							],
							[
								'attr'  => 'fileid',
								'value' => $file['file_id']
							],
							[
								'attr'  => 'delete',
								'value' => in_array( 'D', $file_access ) ? true : false
							],
						],
						'cells' => [
							[
								'value' => App::image_display( [ 
									'src' => in_array( 'R', $file_access ) ? '/images/icon_file-.png' : '/images/icon_file-gray.png', 
									'alt' => 'File', 
									'attr' => [ 
										'id' => "file_image_{$file['file_id']}" 
									] 
								] ),
								'attr'  => [
									'style' => 'text-align: center;',
								]
							],
							[
								'value' => $file['name']
							],
							[
								'value' => ( $file['updated'] )
							],
							[
								'value' => filesize_suffix( $file['filesize'] )
							],
						]
					];
				}
			}
		
		}

		krsort( $breadcrumbs );

		$content_index = str_replace( '%BREADCRUMBS_LIST%', breadcrumb_list( $breadcrumbs ), $content_index );
	}

		$content_index = str_replace(
			'%FILES_LIST%',
			App::table_display( $table_file)
			.js_bind_variable( 'customer.folder_id',    $customer_folder_id ),
		$content_index
		);

		
		if ( isset( $_POST['customer_id'] ) && $result[ $get_customer->id ]['status'] ) {
			
			$tab_address = App::table_display( $table_address );
			$tab_note    = App::table_display( $table_notes );
			$tab_email   = App::table_display( $table_email );
			$tab_phone   = App::table_display( $table_phone );

			$content_addedit = str_replace( '%FORM_CONTENT%',
				App::form_wrapper( 'customer_save', [
					'Customer' => [
						'content' 	=> [
							'Customer Information' => $customer_form->render() . $remark . $flagnote_form->render() . $flagnote,
							'Address' => $address_form->render() . $tab_address,
							'Notes' => $note_form->render()  . $tab_note, 
							'Email' => $email_form->render() . $tab_email,
							'Phone Number' =>$phone_form->render() . $tab_phone
		
						]
					],

				] ),
				$content_addedit
			); 

		} else {

			$content_addedit = str_replace( '%FORM_CONTENT%',
				App::form_wrapper( 'customer_save', [
					'Customer' => [
						'content' =>  [
							'Customer Information' => $customer_form->render()
		
						]
					],

				] ),
				$content_addedit
			); 		
		}
		
		$content_index = str_replace( '%ADD_FILE%', 'Add File', $content_index );
		$content_index = str_replace( '%ADD_FOLDER%', 'Add Folder', $content_index );
		$content_addedit = str_replace( '%BACK_BUTTON_FUNCTION%', 'back-customer', $content_addedit );

		echo json_encode( [
			'status'  => 'success',
			'content' => $content_addedit . ( isset( $customer['customer_id'] ) ? $content_index : '')
		] );
		
	} catch ( Exception $e ) {
		error_log( 'DEBUG: ' . $jsonrpc_client->result_raw );

		echo json_encode( [
			'status'  => FALSE,
			'errors' => $jsonrpc_client->result_raw
		] );
	}

?>
