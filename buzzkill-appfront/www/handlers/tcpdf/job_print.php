<?php

// Common start
include( "{$_SERVER['DOCUMENT_ROOT']}/../components/start.php" );
require_once( $config->get('tcpdf\server'));
// Extend the TCPDF class to create custom Header and Footer
// Setup the JSON-RPC client
$jsonrpc_client = new jsonrpc\client();
$jsonrpc_client->server( $config->get( 'jsonrpc\main\server' ));

if ( $_GET['task'] == 'printjob' ) { 

    if ( isset( $_GET['job_idtr'] ) ) {

		$get_job = new jsonrpc\method( 'job.get' );
		$get_job->param( 'api_token', $jsonrpc_api_token );
		$get_job->param( 'hash',      $_SESSION['user']['hash'] );
		$get_job->param( 'job_id',$_GET['job_idtr'] );
		$get_job->param( 'selected_job', 1 );
		$get_job->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_job );

	}

    $jsonrpc_client->send();
    $result = jsonrpc\client::parse_result( $jsonrpc_client->result );

    if ( isset( $_GET['job_idtr'] ) && $result[ $get_job->id ]['status'] ) {
        
        $job_var        = $result[ $get_job->id ]['data']['job'][0];
        $phone_number   = $result[ $get_job->id ]['data']['job_customer_phone'];
        $customer_email = $result[ $get_job->id ]['data']['job_customer_email'];
        $job_property   = $result[ $get_job->id ]['data']['job_property'][0];
        $job_chemical   = $result[ $get_job->id ]['data']['job_chemical'];
        $complete_job   = $job_var['complete'];
        
    }

    $first_name    = ( isset( $job_var['first_name'] ) 	  ? $job_var['first_name'] 	  : '');
    $last_name 	   = ( isset( $job_var['last_name'] )  	  ? $job_var['last_name']  	  : '');
    $property_name = ( isset( $job_property['name'] )     ? $job_property['name'] 	  : '');
    $address1 	   = ( isset( $job_property['address1'] ) ? $job_property['address1'] : '');
    $address2 	   = ( isset( $job_property['address2'] ) ? $job_property['address2'] : '');
    $city 	  	   = ( isset( $job_property['city'] ) 	  ? $job_property['city'] 	  : '');
    $state 	  	   = ( isset( $job_property['state'] )	  ? $job_property['state'] 	  : '');
    $zip 	  	   = ( isset( $job_property['zip'] ) 	  ? $job_property['zip'] 	  : '');

    $job_status   = ( isset( $job_var['complete'] ) ? 'Completed' : 'Uncomplete') ;
    $job_assigned = ( isset( $job_var['user_fname'] ) || isset( $job_var['user_fname'] ) ? $job_var['user_fname'] .' '. $job_var['user_lname']  : '');
    $user_license = ( isset( $job_var['license_number'] ) ? $job_var['license_number']: '');
    $job_service  = ( isset( $job_var['service_name'] )    ? $job_var['service_name']   : '');
    $job_price    = ( isset( $job_var['price'] ) 		   ? $job_var['price'] 		    : '');
    $job_start    = ( isset( $job_var['start_datetime'] )  ? App::format_date( $job_var['start_datetime'] ) :'' );
    $job_end      = ( isset( $job_var['end_datetime'])     ? $job_var['end_datetime'] :'' );
    $job_end_0    = ( $job_end == "0000-00-00 00:00:00"    ? '0000-00-00 00:00:00' :App::format_date ( $job_end ));
}

class MYPDF extends TCPDF {

    //Page header
    public function Header() {
        // Logo
        $image_file = K_PATH_IMAGES.'exterminating-logo.png';
        $this->Image($image_file, 10, 8, 40, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // Set font
        $this->SetFont('helvetica', 'B', 18);
        // Title
        $this->Ln(3);
        $this->Cell(0, 13, 'General Exterminating', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(7);
        $this->SetFont('helvetica', '', 12);
        $this->Cell(0, 15, '12040 N. 111th Ave. Youngtown, AZ 85363', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(6);
        $this->Cell(0, 15, '623-977-2100', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(6);
        $this->Cell(0, 15, 'License (C4078)', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    
    }
}

// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
// $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
// $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
// $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// create new PDF document
// $pdf = new TCPDF('P','mm','A4');

// add a page
$pdf->AddPage();
// $pdf->Ln();
$pdf->Ln(30);

$html_customer_details = '
<table>
    <tr>
     <th class="thheader";>Customer Details</th>
    </tr>
    <tr>
        <th class="4colclass";>First name :</th>
        <th class="4colvalue";> '. $first_name .'</th>
        <th class="4colclass";>Last name :</th>
        <th class="4colvalue";> '. $last_name .' </th>
    </tr>
    <tr>
        <th class="2colclass";>Property name :</th>
        <th class="2colvalue";>'. $property_name .' </th>
    </tr>
    <tr>
        <th class="2colclass";>Address 1 :</th>
        <th class="2colvalue";>'. $address1 .' </th>
    </tr>
    <tr>
        <th class="2colclass";>Address 2 :</th>
        <th class="2colvalue";>'. $address2 .' </th>
    </tr>
    <tr>
        <th class="2colclass";>City :</th>
        <th class="2colvalue";>'. $city .' </th>
    </tr>
    <tr>
        <th class="2colclass";>State :</th>
        <th class="2colvalue";>'. $state .' </th>
    </tr>
    <tr>
        <th class="2colclass";>Zip :</th>
        <th class="2colvalue";>'. $zip .' </th>
    </tr>

</table>

<style>
table {
    border-collapse:collapse;
}
th {
    border:1px solid black;
    height : 22px;
    }
.thheader {
    text-align : center;
    font-weight:bold;
    background-color:#00407C;
    color:#fff;
}
.4colclass {
    font-weight:bold;
    width : 140px;
}
.4colvalue {
    text-align : center;
    width : 196.5px;
}
.2colclass {
    font-weight:bold;
    width : 140px;
}
.2colvalue {
    width : 532.5px;
}
</style>';

$pdf->writeHTMLCell( 192,0,9,'',$html_customer_details,0 );
$pdf->Ln();

//Makte table Phone number
    $html_phone = "
        <table>
            <tr>
                <th>Phone Number</th>
                <th>Type</th>
                <th>SMS Authorize</th>
            </tr>
    ";

    foreach ( $phone_number as $phone ) { 
        $html_phone .= " 
                <tr>
                    <td>". $phone['phone_number'] ."</td>
                    <td>". $phone['type'] ."</td>
                    <td>". ( $phone['is_sms_authorized'] == "1" ? 'Yes' : '') ."</td>
                </tr>
        ";
    }

     $html_phone .= "     
        </table>
        <style>
        table {
            border-collapse:collapse;
        }
        th,td {
            border:1px solid black;
        }
        table tr th {
            background-color:#D8972B;
            color:#fff;
            font-weight:bold;
        }
        </style>
    ";

$pdf->writeHTMLCell( 192,0,9,'',$html_phone,0 );
$pdf->Ln();

    $html_email = "
    <table>
        <tr>
            <th>Email Address</th>
            <th>Primary</th>
        </tr>
    ";

    foreach ( $customer_email as $email ) {
        $html_email .= " 
                <tr>
                    <td>". $email['email'] ."</td>
                    <td>". ( $email['primary'] == "1" ? 'Yes' : '') ."</td>
                </tr>
        ";
    }

    $html_email .= "       
    </table>
    <style>
    table {
        border-collapse:collapse;
    }
    th,td {
        border:1px solid black;
    }
    table tr th {
        background-color:#D8972B;
        color:#fff;
        font-weight:bold;
    }
    </style>
    ";

$pdf->writeHTMLCell( 192,0,9,'',$html_email,0 );

$pdf->Ln();
$pdf->Ln(6);

$html_job_details = '
<table>
    <tr>
     <th class="thheader";>Job Details</th>
    </tr>
    <tr>
        <th class="4colclass";>Assigned :</th>
        <th class="4colvalue";> '. $first_name .'</th>
        <th class="4colclass";>License number :</th>
        <th class="4colvalue";> '. $user_license .' </th>
    </tr>
    <tr>
        <th class="2colclass";>Status :</th>
        <th class="2colvalue";>'. $job_status .' </th>
    </tr>
    <tr>
        <th class="2colclass";>Service :</th>
        <th class="2colvalue";>'. $job_service .' </th>
    </tr>
    <tr>
        <th class="2colclass";>Price: :</th>
        <th class="2colvalue";>'. $job_price .' </th>
    </tr>
    <tr>
        <th class="2colclass";>Start :</th>
        <th class="2colvalue";>'. $job_start .' </th>
    </tr>
    <tr>
        <th class="2colclass";>End :</th>
        <th class="2colvalue";>'. $job_end_0 .' </th>
    </tr>

</table>

<style>
table {
    border-collapse:collapse;
}
th {
    border:1px solid black;
    height : 22px;
    }
.thheader {
    text-align : center;
    font-weight:bold;
    background-color:#00407C;
    color:#fff;
}
.4colclass {
    font-weight:bold;
    width : 140px;
}
.4colvalue {
    text-align : center;
    width : 196.5px;
}
.2colclass {
    font-weight:bold;
    width : 140px;
}
.2colvalue {
    width : 532.5px;
}
</style>';

$pdf->writeHTMLCell( 192,0,9,'',$html_job_details,0 );

$pdf->Ln();
$pdf->Ln(6);

$html_chemical_header = '
<table>
    <tr>
     <th class="thheader";>Chemicals</th>
    </tr>
</table>
<style>
table {
    border-collapse:collapse;
}
.thheader {
    height : 22px;
    text-align : center;
    font-weight:bold;
    background-color:#00407C;
    color:#fff;
}
</style>';
$pdf->writeHTMLCell( 192,0,9,'',$html_chemical_header,0 );
$pdf->Ln();

$html_chemical = "
    <table>
        <tr>
            <th>Name</th>
            <th>Quantity</th>
        </tr>
    ";

    foreach ( $job_chemical as $chemical ) { 
        $html_chemical .= " 
                <tr>
                    <td>". $chemical['name'] ."</td>
                    <td>". $chemical['quantity'] ."</td>
                </tr>
        ";
    }

    $html_chemical .= "       
    </table>
    <style>
    table {
        border-collapse:collapse;
    }
    th,td {
        border:1px solid black;
    }
    table tr th {
        background-color:#D8972B;
        color:#fff;
        font-weight:bold;
    }
    </style>
    ";

$pdf->writeHTMLCell(192,0,9, '', $html_chemical, 0, 1, 0, true, '', true);

//Close and output PDF document
$pdf->Output('job_details.pdf', 'I');
//============================================================+
// END OF FILE
//============================================================+

?>