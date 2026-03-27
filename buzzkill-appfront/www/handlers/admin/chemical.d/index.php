<?php

// Close session writing
session_write_close();

$get_chemical = new jsonrpc\method( 'admin.chemical.get' );
$get_chemical->param( 'api_token', $jsonrpc_api_token );
$get_chemical->param( 'hash',      $_SESSION['user']['hash'] );
$get_chemical->id = $jsonrpc_client->generate_unique_id();
$jsonrpc_client->method( $get_chemical );

$jsonrpc_client->send(); 
    
$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

if ( $result[ $get_chemical->id ]['status'] ) {
    $table_chemical = [
        'header' => [
            [
                'value' => 'Status'
            ],
            [
                'value' => 'Chemical'
            ],
        ]
    ];

    foreach ( $result[ $get_chemical->id ]['data'] as $chemical ) {
        $table_chemical['body'][] = [
            'data'  => [
                [
                    'attr'  => 'chemical_id',
                    'value' => $chemical['chemical_id']
                ]
            ],
            'cells' => [
                [
                    'value' => ( $chemical['active'] 
                        ? App::image_display( [ 'src' => '/images/active.png',   'alt' => 'Active'   ] ) 
                        : App::image_display( [ 'src' => '/images/inactive.png', 'alt' => 'Inactive' ] )
                    ),
                ],
                [
                    'value' => $chemical['name'] 
                ],
            ]
        ];
    }

    include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );

    $content_index = str_replace( '%TABLE_CONTENT%', App::table_display( $table_chemical ), $content_index );
    $content_index = str_replace( '%ADD_BUTTON_VALUE%',    'Add Chemical', $content_index );
    $content_index = str_replace( '%ADD_BUTTON_FUNCTION%', 'add-chemical', $content_index );

    echo json_encode([
        'status'  => 'success',
        'content' => $content_index
    ]);
} else {
    echo json_encode( [
        'status' => 'error',
        'errors' => $result[ $get_chemical->id ]['message']
    ] );
}

?>
