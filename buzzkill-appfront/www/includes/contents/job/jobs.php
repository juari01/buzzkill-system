<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

include( "{$_SERVER['DOCUMENT_ROOT']}/includes/contents/Content.php" );
require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );

class Job extends Content {

    public function get_list( $jobs, $job_management, $technician, $pay_card ){

    require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
    $index_delete_form = new Form( $form_templates['main_form'] );

        $header = [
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
                'value' => 'Action'
            ]
        ];

        $table_job = [
            'header' => $header
        ];

    foreach ( $jobs as $job ) {

        $open_job = new Form( $form_templates['main_form'] );
        $open_job->add_element( new Element( 'button', [
            'name'  => 'open_job',
            'value' => 'Open',
            'data_id' => $job['job_id'],
            'class' => 'label-required open_job_by_id'
        ] ));

        $edit_job = new Form( $form_templates['main_form'] );
        $edit_job->add_element( new Element( 'button', [
            'name'  => 'edit_job',
            'value' => 'Edit',
            'data_id' => $job['job_id'],
            'class' => 'label-required edit_job_by_id'
        ] ));

        $payment_job = new Form( $form_templates['main_form'] );
        $payment_job->add_element( new Element( 'button', [
            'name'  => 'pay_card_job',
            'value' => 'Pay Job',
            'data_id' => $job['job_id'],
            'class' => 'label-required pay_card_job'
        ] ));
           
        $delete_address = new Form( $form_templates['main_form'] );
        $delete_address->add_element( new Element( 'button', [
            'name'  => 'delete-job-by-id',
            'value' => 'Delete',
            'data_id' => $job['job_id'],
            'class' => 'label-required delete-job-by-id'
        ] ));

        $date_start_time = date($job['start_datetime']);
        $date_end_time   = date($job['end_datetime']);

        $date_start = new DateTime($date_start_time);
        $date_end   = new DateTime($date_end_time);
       

        $body = array(
            'data'  => array(
                array(
                    'attr'  => 'job_id',
                    'value' => $job['job_id']
                )
            ),
            'cells' => [
                [
                    'value' => $job['first_name'] . ' ' . $job['last_name']
                ],
                [
                    'value' => $job['property_name']
                ],
                [
                    'value' => $job['service_name']
                ],
                [
                    'value' => $job['price']
                ],
                [
                    'value' =>   App::format_date( $job['start_datetime'] )
                ],
                [
                    'value' =>( $job['end_datetime'] == '0000-00-00 00:00:00' ? '0000-00-00 00:00:00' : App::format_date( $job['end_datetime'] ))
                ],
                [
                    'value' => ( $pay_card ? $payment_job->render() : '') .
                                ( $technician ? $open_job->render() : '') .
                               ( $job_management ? $edit_job->render() : '') .
                               $delete_address->render()
                               
                ]
            ]
        );  

        $table_job['body'][] = $body;
    }
    return $table_job;
}


public function get_list_selectcustomer( $customers ){

    $header = array(
        array(
            'value' => 'Customer Name'
        ),
        array(
            'value' => 'Action'
        )
    );

    $table_customer = array(
        'header' => $header
    );

foreach ( $customers as $customer ) {

    require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
    $customer_selectform = new Form( $form_templates['main_form'] );

    $selectcustomer_id = $customer[ 'customer_id' ];
    $selectcustomer_first_name = $customer[ 'first_name' ];
    $selectcustomer_last_name  = $customer[ 'last_name' ];

    $selectcustomer_name = $selectcustomer_first_name . ' ' . $selectcustomer_last_name;

    $customer_selectform->add_element( new Element( 'button' , [
        'name'  => $selectcustomer_name,
        'value' => 'Select',
        'data_id' =>  $selectcustomer_id,
        'class' => 'label-required select-customer-by-id'
    ] ));


    $body = array(
        'data'  => array(
            array(
                'attr'  => 'customer_id',
                'value' => $customer['customer_id']
            )
        ),
        'cells' => array(
            array(
                'value' => $selectcustomer_name
            ),
            array(
                'value' => $customer_selectform->render()
            )
        )
    );  

    $table_customer['body'][] = $body;
}
return $table_customer;
}

public function get_list_selectproperty( $properties ){

    $header = array(
        array(
            'value' => 'Property Name'
        ),
        array(
            'value' => 'Address 1'
        ),
        array(
            'value' => 'Address 2'
        ),array(
            'value' => 'City'
        ),
        array(
            'value' => 'State'
        ),array(
            'value' => 'Zip'
        ),
        array(
            'value' => 'Action'
        )
    );

    $table_property = array(
        'header' => $header
    );

foreach ( $properties as $property ) {

    require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
    $property_selectform = new Form( $form_templates['main_form'] );

    $selectproperty_id = $property[ 'property_id' ];
    $selectproperty_name = $property[ 'name' ];

    $property_selectform->add_element( new Element( 'button' , [
        'name'  => $selectproperty_name,
        'value' => 'Select',
        'data_id' =>  $selectproperty_id,
        'class' => 'label-required select-property-by-id'
    ] ));

    $body = array(
        'data'  => array(
            array(
                'attr'  => 'property_id',
                'value' => $property['property_id']
            )
        ),
        'cells' => array(
            array(
                'value' => $property['name']
            ),
            array(
                'value' => $property['address1']
            ),array(
                'value' => $property['address2']
            ),
            array(
                'value' => $property['city']
            ),
            array(
                'value' => $property['state']
            ),
            array(
                'value' => $property['zip']
            ),
            array(
                'value' => $property_selectform->render()
            )
        )
    );  


    $table_property['body'][] = $body;
}
return $table_property;

}


}

?>