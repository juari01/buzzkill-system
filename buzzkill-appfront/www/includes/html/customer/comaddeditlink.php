<?php ob_start(); ?>

<div class="form" data-form="property_tab" style="margin-top: 20px;">
    <ul class="form-wrapper">
        <li data-form="property_tab" class="active" data-name="property_customer">
            <span> Property </span>
        </li>
    </ul>
</div>

<div class="form" data-form="property_form">
    <div data-form="property_tab" class="section active" data-name="property_customer">
            <div class="button-header">
                <input type="button" value="Add Property" class="add-link-property" data-function="add-link-property" style="margin-top: 10px;">
            </div>
            <div data-name="table-container">
            %TABLE_CONTENT%
            </div>
    </div>
</div>

<div class="form" data-form="subscription_tab" style="margin-top: 20px;">
    <ul class="form-wrapper">
        <li data-form="subscription_tab" class="active" data-name="subscription_customer">
            <span> Subscription </span>
        </li>
    </ul>
</div>
<div class="form" data-form="subscription_form">
    <div data-form="subscription_tab" class="section active" data-name="subscription_customer">
        <div class="button-header">
            <input type="button" value="Add Subscription" class="add-subscription" data-function="add-subscription" style="margin-top: 10px;">
        </div>
        <div data-name="table-container">
            %SUBCRIPTION_LIST_D%
        </div>
        <div data-name="table-container">
            %SUBCRIPTION_LIST_W%
        </div>
        <div data-name="table-container">
            %SUBCRIPTION_LIST_M%
        </div>
        <div data-name="table-container">
            %SUBCRIPTION_LIST_Y%
        </div>
    </div>
</div>

<div class="form" data-form="payment_tab" style="margin-top: 20px;">
    <ul class="form-wrapper">
        <li data-form="payment_tab" class="active" data-name="payment_customer">
            <span> Payment </span>
        </li>
    </ul>
</div>
<div class="form" data-form="payment_form">
    <div data-form="payment_tab" class="section active" data-name="payment_customer">
        <div class="payment_profile">
            <h2 class="content-">Payment Profile</h2>
       
            <div class="elements content">
                <div>
                    <h1>Profile ID: %PROFILE_ID%</h1> 
                </div>
                <hr width="50%" />
                <div class="button-header">
                    <input type="button" value="Add Payment" id="add-payment-profile" class="add-payment-profile"  style="margin-top: 10px;">
                </div>
                <div data-name="table-container">
                    %TABLE_PAYMENT_PROFILE%
                </div>
            </div>
        </div>
    </div>
</div>

<div class="form" data-form="file_tab" style="margin-top: 20px;">
    <ul class="form-wrapper">
        <li data-form="file_tab" class="active" data-name="file_customer">
            <span> File </span>
        </li>
    </ul>

    <div data-form="file_tab" class="section active" data-name="file_customer">

            <div id="showaddfile" style="margin-top: 10px;">
                <div class="button-header">
                    <input type="button" name="add-file" value="%ADD_FILE%" data-function="add-file">
                    <input type="button" name="add-folder" value="%ADD_FOLDER%" data-function="add-folder">
                </div>

                <div class="form add-file" style="display: none;margin-top: 10px;">
                    <form id="form-uploader" name="form_uploader">
                        <div class="input file width-500px">
                            <span class="label">File</span>
                            <div class="container">
                                <input type="file" name="file[]" multiple class="display-none" id="file-upload"
                                    accept="image/*">

                                <!-- Drag and Drop container-->
                                <div class="file-upload-area">
                                    <h1>Drag and Drop file here<br />Or Click "Choose Files"</h1>
                                </div>
                            </div>
                        </div>
                        <div id="file-upload-list"></div>
                        <div class="input button">
                            <span class="input">
                                <input type="button" value="Upload" class="upload" style="margin-top: 10px;">
                            </span>
                        </div>
                    </form>
                </div>
                <div class="form add-folder" style="display: none; margin-top: 15px;">
                    <form>
                        <div class="input text">
                            <span class="label">Folder Name</span><br>
                            <span class="input">
                                <input type="text" name="folder_name">
                            </span>
                        </div>
                        <div class="input button">
                            <span class="input">
                                <input type="button" value="Create Folder" class="create-folder">
                            </span>
                        </div>
                    </form>
                </div><!-- /.add-folder -->

                <br>
                <div id="folder_breadcrumbs">
                    <a class="breadcrumbsclick" href="#">
                        %BREADCRUMBS_LIST%
                    </a>
                </div>

                <div class="files_table_content">
                    %FILES_LIST%
                </div>
            </div>
        <!-- </div> -->
    </div><!-- /.section -->
</div><!-- /.form-container -->
<script type="text/javascript">

var folder_id   = $('[name=folder_id]').val();
var customer_id = $('[name=customer_id]').val();

$( 'tr.file' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			if( $( this ).hasClass( 'grayed' ) ) {
				alert( 'You do not have permission to access this resource.' );
			} else {
				customer.file_get( $( this ).data( 'fileid' ));
			}

			e.handled = true;
		}
	} );

    $( 'tr.folder' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			if( $( this ).hasClass( 'grayed' ) ) {
				alert( 'You do not have permission to access this resource.' );
			} else {
				var dstfolder_id = $( this ).data( 'folderid' )
               customer.subfolder_id = dstfolder_id
			   customer.folder_list( dstfolder_id );
			}

			e.handled = true;
		}
	} );
  
      
</script>

<?php $content_index = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="button-header">
	<input type="button" value="Back" class="back" data-function="back-customer">
	<input type="button" value="Save" class="save" data-function="save">
</div><!-- /.button-header -->
<div class="errors"></div>
%FORM_CONTENT%

<?php $content_addedit = ob_get_clean(); ?>
