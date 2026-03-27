<?php 

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;
// Close session writing
session_write_close();


$get_payment_profile = new jsonrpc\method( 'customer.get_payment_profile' );
$get_payment_profile->param( 'api_token', $jsonrpc_api_token );
$get_payment_profile->param( 'hash',      $_SESSION['user']['hash'] );
$get_payment_profile->param( 'customer_id', isset( $_POST['job_customer_id'] ) ? $_POST['job_customer_id'] : NULL );
$get_payment_profile->id = $jsonrpc_client->generate_unique_id();
$jsonrpc_client->method( $get_payment_profile );

$jsonrpc_client->send();

$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
$payment_form = new Form( $form_templates['main_form'] );

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_id',
    'name'  => 'job_id',
    'value' => ( isset( $_POST['job_id'] ) ? $_POST['job_id'] : '' ),
    'class' => 'width-300px label-required'
]));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_user_id',
    'name'  => 'job_user_id',
    'value' => ( isset( $_POST['job_user_id'] ) ? $_POST['job_user_id'] : '' ),
    'class' => 'width-300px label-required'
]));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_customer_id',
    'name'  => 'job_customer_id',
    'value' => ( isset( $_POST['job_customer_id'] ) ? $_POST['job_customer_id'] : '' ),
    'class' => 'width-300px label-required'
]));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_profile_id',
    'name'  => 'job_profile_id',
    'value' => ( isset( $_POST['job_profile_id'] ) ? $_POST['job_profile_id'] : '' ),
    'class' => 'width-300px label-required'
]));

$payment_form->add_element( new Element( 'hidden', [
    'label' => 'job_property_id',
    'name'  => 'job_property_id',
    'value' => ( isset( $_POST['job_property_id'] ) ? $_POST['job_property_id'] : '' ),
    'class' => 'width-300px label-required'
] ));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_service_id',
    'name'  => 'job_service_id',
    'value' => ( isset( $_POST['job_service_id'] ) ? $_POST['job_service_id'] : '' ),
    'class' => 'width-300px label-required'
] ));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_user_name',
    'name'  => 'job_user_name',
    'value' => ( isset( $_POST['job_user_name'] ) ? $_POST['job_user_name'] : '' ),
    'class' => 'width-300px label-required'
]));

$payment_form->add_element( new Element( 'hidden', [
    'label' => 'job_customer_name',
    'name'  => 'job_customer_name',
    'value' => ( isset( $_POST['job_customer_name'] ) ? $_POST['job_customer_name'] : '' ),
    'class' => 'width-300px label-required'
] ));

$payment_form->add_element( new Element( 'hidden', [
    'label' => 'job_property_name',
    'name'  => 'job_property_name',
    'value' => ( isset( $_POST['job_property_name'] ) ? $_POST['job_property_name'] : '' ),
    'class' => 'width-300px label-required'
] ));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_service_name',
    'name'  => 'job_service_name',
    'value' => ( isset( $_POST['job_service_name'] ) ? $_POST['job_service_name'] : '' ),
    'class' => 'width-300px label-required'
] ));

$payment_form->add_element( new Element( 'hidden', [
    'label' => 'job_price',
    'name'  => 'job_price',
    'value' => ( isset( $_POST['job_price'] ) ? $_POST['job_price'] : '' ),
    'class' => 'width-300px label-required'
] ));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_start',
    'name'  => 'job_start',
    'value' => ( isset( $_POST['job_start'] ) ? $_POST['job_start'] : '' ),
    'class' => 'width-300px label-required'
] ));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_end',
    'name'  => 'job_end',
    'value' => ( isset( $_POST['job_end'] ) ? $_POST['job_end'] : '' ),
    'class' => 'width-300px label-required'
] ));

$payment_form->add_element( new Element('hidden', [
    'label' => 'job_complete',
    'name'  => 'job_complete',
    'value' => ( isset( $_POST['job_complete'] ) ? $_POST['job_complete'] : '' ),
    'class' => 'width-300px label-required'
] ));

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
            'value' => 'Card Type'
        ],	
        [
            'value' => 'Default'
        ],	
        [
            'value' => 'Action'
        ]
    ]
];

if ( isset( $_POST['job_customer_id'] ) && $result[ $get_payment_profile->id ]['status'] ) {

    $payments = $result[ $get_payment_profile->id ]['data'];

    foreach ( $payments as $payment ) { 

        $profile_id   	   	  = $payment['profile_id'];
        $payment_adn_profile  = $payment['adn_paymentprofileid'];
        $payment_type 	   	  = $payment['type'];
        $payment_last_four 	  = $payment['last_four'];
        $payment_expire	   	  = $payment['expire'];
        $payment_card_type	  = $payment['card_type'];
        $payment_default	  = $payment['is_default'];

        $select_payment_form  = new Form( $form_templates['main_form'] );
        $select_payment_form->add_element( new Element( 'button', [
                'name'  => $payment_adn_profile,
                'value' => 'Select',
                'data_id' => $profile_id,
                'class' => 'label-required select-payment-by-id'
        ] ));

        $table_payment_profile['body'][] = [
            'data'  => [
                [
                    'attr'  => 'profile_id',
                    'value' => $profile_id
                ]
            ],
            'cells' => [

                [
                    'value' => $payment_adn_profile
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
                    'value' => $payment_card_type
                ],
                [
                    'value' => ( $payment_default == '1' 
                        ? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
                        : App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
                        ),
                ],
                [
                    'value' => $select_payment_form->render()
                ]
            ]
        ];
    }
    
}


if ( $result[ $get_payment_profile->id ]['status'] ) {

    include("{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php");
    $select_payment_addedit = str_replace(
        '%PAYMENT_PROFILE_CONTENT%',
        App::table_display( $table_payment_profile ),
        $select_payment_addedit
    );

    echo json_encode( [
        'status'  => TRUE,
        'content' => $select_payment_addedit . $payment_form->render()
    ] );

} else {

    echo json_encode( [
        'status' => FALSE,
        'errors' => $result[ $get_users->id ]['message']
    ] );
}

?>
