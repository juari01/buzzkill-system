<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

include( "{$_SERVER['DOCUMENT_ROOT']}/includes/contents/Content.php" );

class report extends Content {
    public function get_list( $completed ){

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
                'value' => 'Assigned'
            ],
            [
                'value' => 'Date Completed'
            ]
        ];

        $table_completed = array(
            'header' => $header
        );

        foreach ( $completed as $complete ) {

            $body = array(
                'data'  => array(
                    array(
                        'attr'  => 'job_id',
                        'value' => $complete['job_id']
                    )
                ),
                'cells' =>[
                    [
                        'value' => $complete['first_name'] . ' ' . $complete['last_name']
                    ],
                    [
                        'value' => $complete['property_name']
                    ],
                    [
                        'value' => $complete['service_name']
                    ],
                    [
                        'value' => $complete['price']
                    ],
                    [
                        'value' =>   App::format_date( $complete['start_datetime'] )
                    ],
                    [
                        'value' =>( $complete['end_datetime'] == '0000-00-00 00:00:00' ? '0000-00-00 00:00:00' : App::format_date( $complete['end_datetime'] ))
                    ],
                    [
                        'value' => $complete['user_fname'] . ' ' . $complete['user_lname']
                    ],
                    [
                        'value' =>App::format_date( $complete['complete'] )
                    ]
                ]
            );  
    
            $table_completed['body'][] = $body;
        }

        return $table_completed;
    }
}

?>