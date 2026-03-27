
<?php ob_start(); 
// JOB INDEX PAGE
?>
<!-- Add job button -->
<input type="button" value="Add Job" data-function="add-job">

<!-- Jobs overdue -->
<div class="form" data-form="overdue_tabs" style="margin-top: 20px;">
	<div class="form-container">
		<h2 class="content-overdue">Overdue</h2>
		<div class="elements content-overdue ">
			%TABLE_CONTENT_OVERDUE%
		</div>
	</div>
</div>

<!-- Jobs due -->
<div class="form" data-form="due_tabs" style="margin-top: 20px;">
	<div class="form-container">
		<h2 class="content-due">Due</h2>
		<div class="elements content-due ">
			%TABLE_CONTENT_DUE%
		</div>
	</div>
</div>

<!-- Jobs assigned -->
<div class="form" data-form="assign_tab" style="margin-top: 20px;">
	<ul class="form-wrapper">
		<li data-form="assign_tab" class="active" data-name="assign_job">
			<span> Assigned </span>
		</li>
	</ul>
</div>
<div class="form" data-form="assign_form">
<div data-form="assign_tab" class="section active" data-name="assign_job">
	
	<?php
		foreach ( $group_assign_user as $job_assign ) {
	?>
		
	<div class="assign_profile">
		<h2 class="content-"><?php echo $job_assign['user_fname'] . ' ' . $job_assign['user_lname'] ?></h2>

		<div class="elements content-assigned ">
			<input type="button" value="View map" data-id="<?php echo $job_assign['user_id'] ?>"  data-function="job_map">
			%TABLE_CONTENT_ASSIGNED<?php echo $job_assign['user_id'] ?>%
		</div>
	</div>
	<br>
		
	<?php
		}
	?>

</div>
</div>

<!-- Completed Unpaid -->
<div class="form" data-form="assigned_tabs" style="margin-top: 20px;">
	<div class="form-container">
		<h2 class="content-assigned">Completed Unpaid</h2>
		<div class="elements content-assigned ">
			%TABLE_CONTENT_COMPLETE_UNPAID%
		</div>
	</div>
</div>
<?php $content_index = ob_get_clean(); ?>

<?php ob_start(); 
//JOB ADD-EDIT PAGE
?>
<div class="button-header">
	<input type="button" value="Back" class="back_add_edit">
	<input type="button" value="Save" class="save" data-function="save">
</div><!-- /.button-header -->
<div class="errors"></div>
%FORM_CONTENT%

<script type="text/javascript">
    $('.float_only').keypress(function(event) {
      if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
        event.preventDefault();
      }
    });
</script>
<?php $content_addedit = ob_get_clean(); ?>


<?php ob_start(); 
//SELECT ASSIGNED USER PAGE
?>
<div class="button-header">
	<input type="button" value="Back" class="back-select-user-job">
</div><!-- /.button-header -->
<div data-name="table-container">
	%USER_TABLE_CONTENT%
</div><!-- USER_TABLE_CONTENT -->
<div class="errors"></div>

<script type="text/javascript">

$( document ).ready( function() {

	$(".back-select-user-job").off().on('click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			e.handled = true;
			back_page();
		}
	});

	$(".select-user-by-id").off().on( 'click', function( e ) {
		e.preventDefault();
        e.stopPropagation();
		
		var job_id 			    = $( '[name=job_id]' ).val();
		var select_user_id      = $( this ).data('id');
		var select_user_name    = $( this ).prop('name');
        var job_customer_id     = $( '[name=job_customer_id]' ).val();
        var job_profile_id      = $( '[name=payment_profile_id]' ).val();
		var job_property_id     = $( '[name=job_property_id]' ).val();
        var job_customer_name   = $( '[name=job_customer_name]' ).val();
        var job_adn_profile     = $( '[name=job_adn_profile]' ).val();
		var job_payment_profile = $( '[name=job_payment_profile]' ).val();
        var job_property_name   = $( '[name=job_property_name]' ).val();
        var job_service_id 	    = $( '[name=job_service_id]' ).val();
		var job_service_name    = $( '[name=job_service_name]' ).val();
		var job_price           = $( '[name=job_price]' ).val();
        var job_start           = $( '[name=job_start]' ).val();
        var job_end             = $( '[name=job_end]' ).val();
        var job_complete        = $( '[name=job_complete]' ).val();

		load_page('job', {
			'task' 			     : 'addedit',
			'js_user_id' 		 : select_user_id,
			'job_user_name' 	 : select_user_name,
            'JSjob_id' 	         : job_id,
            'job_customer_id' 	 : job_customer_id,
            'job_profile_id' 	 : job_profile_id,
            'job_adn_profile' 	 : job_adn_profile,
            'job_payment_profile': job_payment_profile,
            'job_property_id' 	 : job_property_id,
            'job_customer_name'  : job_customer_name,
            'job_property_name'  : job_property_name,
            'job_service_id' 	 : job_service_id,
			'job_service_name'   : job_service_name,
			'job_price'     	 : job_price,
            'job_start'          : job_start,
            'job_end'            : job_end,
            'job_complete'       : job_complete
            
        }, job.form_actions );

	});
});
</script>

<?php $select_user_addedit = ob_get_clean(); ?>

<?php ob_start(); 
//SELECT CUSTOMER PAGE
?>
<div class="row">
      <div class="col-1">
	 	<input type="button" value="Back" class="back-select-customer-job">
		<span class="page_nav" data-name="page-container">%PAGES%</span>
      </div>
      <div class="col-2">
	  <span class="search"><input type="text" id="search" name="search" class="search-customer-job" placeholder=" search..."></span>
      </div>
</div>
<div class="table-container" data-name="table-container">
%CUSTOMER_CONTENT%
</div>

<script type="text/javascript">

$( document ).ready( function() {

	$(".back-select-customer-job").off().on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			e.handled = true;
			back_page();
		}
	});

	if( typeof window.selectcustomer === 'undefined' ) {
			 window.selectcustomer = {};
			
	}

	if( typeof window.selectcustomer.page !== 'undefined' ) {
			 selectcustomer_search();
	}else{
		 window.selectcustomer.page = 1;
	}

	if( typeof window.selectcustomer.search !== 'undefined' && window.selectcustomer.search != '' ) {
		
		 window.selectcustomer.search = '';
		 window.selectcustomer.page   = 1;
		selectcustomer_search();

	} else {

		 window.selectcustomer.search = '';
		 window.selectcustomer.page   = 1;
		selectcustomer_search();
	}

	$( 'span[data-function=view-page]' ).on( 'click', function() {
		window.selectcustomer.page = $( this ).data( 'page-num' );
			selectcustomer_search();

	} );

	$('.search-customer-job').off().on( "keyup", function(e) {
		 window.selectcustomer.search = $( this ).val();
		 window.selectcustomer.page   = 1;

			selectcustomer_search();
	});

	function selectcustomer_search() {
		
		var property_id = $( '[name=property_id]' ).val();
		var values = {
			'task'   	  : 'job_select_customer',
			'property_id' : property_id,
			'i'       	  : window.selectcustomer.page,
			'search' 	  : window.selectcustomer.search
		};

		$.post( '/handlers/job.php', values, function ( result ) {
			var result_json = $.parseJSON( result ); 

			if ( result_json.status == 'success' ) {

				$( 'div[data-name=table-container]' ).html( result_json['content']['table'] );
				$( 'span[data-name=page-container]' ).html( result_json['content']['pages'] );

				$( '.encrypted-text' ).each( function() {
				  let text = $( this ).data( 'text' );
				  $( this ).html( atob( text ));
				});

				$(".select-customer-by-id").off().on( 'click', function( e ) {

				e.preventDefault();
				e.stopPropagation();
					
				var job_id 				 = $( '[name=job_id]' ).val();
				var job_user_id 		 = $( '[name=job_user_id]' ).val();
				var job_user_name 		 = $( '[name=job_user_name]' ).val();
				var select_customer_id   = $(this).data('id');
				var select_customer_name = $(this).prop('name');
				var job_service_id 	     = $( '[name=job_service_id]' ).val();
				var job_service_name     = $( '[name=job_service_name]' ).val();
				var job_price            = $( '[name=job_price]' ).val();
				var job_start            = $( '[name=job_start]' ).val();
				var job_end              = $( '[name=job_end]' ).val();
				var job_complete         = $( '[name=job_complete]' ).val();

				load_page('job', {
					'task' 			    : 'addedit',
					'addlinkcustomer'   : true,
					'JSjob_id' 	  	    : job_id,
					'job_user_id' 		: job_user_id,
					'job_customer_id' 	: select_customer_id,
					'job_service_id' 	: job_service_id,
					'job_user_name' 	: job_user_name,
					'job_customer_name' : select_customer_name,
					'job_service_name'  : job_service_name,
					'job_price'     	: job_price,
					'job_start'     	: job_start,
					'job_end'     		: job_end,
					'job_complete'      : job_complete
					
				}, job.form_actions);

				} );


				$( 'span[data-function=view-page]' ).on( 'click', function() {
				 window.selectcustomer.page = $( this ).data( 'page-num' );
		
				selectcustomer_search();
				
				} );

			}
			else 
			{
				alert( result );
			}


		} );

	}
} );
</script>
<?php $select_customer_addedit = ob_get_clean(); ?>


<?php ob_start(); 
//SELECT PAYMENT PROFILE
?>
<div class="row">
      <div class="col-1">
	 	<input type="button" value="Back" class="back-select-payment-job">
      </div>

</div>
<div class="table-container" data-name="table-container">
%PAYMENT_PROFILE_CONTENT%
</div>

<script type="text/javascript">

	$( document ).ready( function() {
		
		$(".back-select-payment-job").off().on( 'click', function( e ) {
			e.preventDefault();
			if ( e.handled !== true ) {
				e.handled = true;
				back_page();
			}
		} );

		$(".select-payment-by-id").off().on( 'click', function( e ) {
			e.preventDefault();
			e.stopPropagation();

			var job_id 			  = $( '[name=job_id]' ).val();
			var job_profile_id    = $( this ).data('id');
			var job_adn_profile   = $( this ).prop('name');
			var job_customer_id   = $( '[name=job_customer_id]' ).val();
			var job_user_id 	  = $( '[name=job_user_id]' ).val();
			var job_property_id   = $( '[name=job_property_id]' ).val();
			var job_user_name     = $( '[name=job_user_name]' ).val();
			var job_customer_name = $( '[name=job_customer_name]' ).val();
			var job_property_name = $( '[name=job_property_name]' ).val();
			var job_service_id 	  = $( '[name=job_service_id]' ).val();
			var job_service_name  = $( '[name=job_service_name]' ).val();
			var job_price         = $( '[name=job_price]' ).val();
			var job_start         = $( '[name=job_start]' ).val();
			var job_end           = $( '[name=job_end]' ).val();
			var job_complete      = $( '[name=job_complete]' ).val();

			load_page('job', {
				'task' 			    : 'addedit',			
				'JSjob_id' 	        : job_id,
				'job_user_id' 	    : job_user_id,
				'job_customer_id' 	: job_customer_id,
				'job_user_name'     : job_user_name,
				'job_profile_id' 	: job_profile_id,
				'job_adn_profile' 	: job_adn_profile,
				'job_property_id' 	: job_property_id,
				'job_customer_name' : job_customer_name,
				'job_property_name' : job_property_name,
				'job_service_id' 	: job_service_id,
				'job_service_name'  : job_service_name,
				'job_price'     	: job_price,
				'job_start'         : job_start,
				'job_end'           : job_end,
				'job_complete'      : job_complete,
				'job_select_payment': true
				
			}, job.form_actions );
		
		});

	});
</script>

<?php $select_payment_addedit = ob_get_clean(); ?>

<?php ob_start(); 
//SELECT PROPERTY PAGE
?>
<div class="row">
      <div class="col-1">
	 	<input type="button" value="Back" class="back-select-property-job">
		<span class="page_nav" data-name="page-container">%PAGES%</span>
      </div>
      <div class="col-2">
	  <span class="search"><input type="text" id="search" name="search" class="search-property-job" placeholder=" search..."></span>
      </div>
</div>
<div class="table-container" data-name="table-container">
%PROPERTY_CONTENT%
</div>

<script type="text/javascript">

$( document ).ready( function() {

	$(".back-select-property-job").off().on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			e.handled = true;
			back_page();
		}
	});

	
		if( typeof window.selectproperty === 'undefined' ) {
			window.selectproperty = {};		
		}

		if( typeof window.selectproperty.page !== 'undefined' ) {
			selectproperty_search();
		}else{
			window.selectproperty.page = 1;
		}

		if( typeof window.selectproperty.search !== 'undefined' && window.selectproperty.search != '' ) {
			
			window.selectproperty.search = '';
			window.selectproperty.page   = 1;
			selectproperty_search();

		} else 
		{

			window.selectproperty.search = '';
			window.selectproperty.page   = 1;
			selectproperty_search();

		}

		$( 'span[data-function=view-page]' ).on( 'click', function() {
			
			window.selectproperty.page = $( this ).data( 'page-num' );
			selectproperty_search();

		} );


		$('.search-property-job').off().on( "keyup", function(e) {
		 window.selectproperty.search = $( this ).val();
		 window.selectproperty.page   = 1;

		selectproperty_search();
		});


		function selectproperty_search() { 

		var job_customer_id = $( '[name=job_customer_id]' ).val();
	
		var values = {
			'task'   	  : 'job_select_property',
			'job_customer_id' : job_customer_id,
			'i'       	  : window.selectproperty.page,
			'search' 	  : window.selectproperty.search
		};

		$.post( '/handlers/job.php', values, function ( result ) { 
			var result_json = $.parseJSON( result ); 

			if ( result_json.status == 'success' ) {

				$( 'div[data-name=table-container]' ).html( result_json['content']['table'] );
				$( 'span[data-name=page-container]' ).html( result_json['content']['pages'] );

				$( '.encrypted-text' ).each( function() {
				  let text = $( this ).data( 'text' );
				  $( this ).html( atob( text ));
				});


				$(".select-property-by-id").off().on( 'click', function( e ) {
					e.preventDefault();
					e.stopPropagation();
			
					var job_id 			     = $( '[name=job_id]' ).val();
					var job_user_id 	     = $( '[name=job_user_id]' ).val();				
					var job_customer_id 	 = $( '[name=job_customer_id]' ).val();
					var job_service_id 	     = $( '[name=job_service_id]' ).val();
					var job_profile_id       = $( '[name=payment_profile_id]' ).val();
 					var job_adn_profile      = $( '[name=job_adn_profile]' ).val();
					var job_payment_profile  = $( '[name=job_payment_profile]' ).val();
					var job_user_name  		 = $( '[name=job_user_name]' ).val();
					var job_customer_name    = $( '[name=job_customer_name]' ).val();
					var job_payment          = $( '[name=job_payment_profile]' ).val();
					var job_service_name     = $( '[name=job_service_name]' ).val();
					var select_property_id   = $(this).data('id');
					var select_property_name = $(this).prop('name');
					var job_price            = $( '[name=job_price]' ).val();
					var job_start            = $( '[name=job_start]' ).val();
					var job_end              = $( '[name=job_end]' ).val();
					var job_complete         = $( '[name=job_complete]' ).val();

					load_page('job', {
						'task' 			     : 'addedit',
						'addlinkproperty'    : true,
						'JSjob_id' 	         : job_id,
						'job_user_id' 		 : job_user_id,
						'job_customer_id' 	 : job_customer_id,
						'job_service_id' 	 : job_service_id,
						'job_profile_id'     : job_profile_id,
						'job_adn_profile'    : job_adn_profile,
						'job_payment_profile': job_payment_profile,
						'job_user_name' 	 : job_user_name,
						'job_customer_name'  : job_customer_name,
						'job_payment' 		 : job_payment,
						'job_service_name'   : job_service_name,
						'property_id' 	     : select_property_id,
						'property_name'      : select_property_name,
						'job_price'     	 : job_price,
						'job_start'     	 : job_start,
						'job_end'     		 : job_end,
						'job_complete'       : job_complete
						
					}, job.form_actions );

				} );

				$( 'span[data-function=view-page]' ).on( 'click', function() {
				 window.selectproperty.page = $( this ).data( 'page-num' );
		
				 selectproperty_search();
				
				} );
			}
			else 
			{
				alert( result );
			}
		} );
	}
} );
</script>
<?php $select_property_addedit = ob_get_clean(); ?>

<?php ob_start(); 
//SELECT SERVICES PAGE
?>
<div class="row">
      <div class="col-1">
	 	<input type="button" value="Back" class="back-select-service-job">
      </div>
</div>
<div class="table-container" data-name="table-container">
%SERVICES_CONTENT%
</div>

<script type="text/javascript">

	$( document ).ready( function() {

		$( ".back-select-service-job" ).off().on( 'click', function( e ) {
			e.preventDefault();
			if ( e.handled !== true ) {
				e.handled = true;
				back_page();
			}
		});

		$(".select-services-by-id").off().on( 'click', function( e ) {
        e.preventDefault();
        e.stopPropagation();

        var job_id 			    = $( '[name=job_id]' ).val();
        var job_user_id 	    = $( '[name=job_user_id]' ).val();
        var job_customer_id 	= $( '[name=job_customer_id]' ).val();
        var job_property_id 	= $( '[name=job_property_id]' ).val();
		var job_profile_id      = $( '[name=payment_profile_id]' ).val();
		var job_adn_profile     = $( '[name=job_adn_profile]' ).val();
		var job_payment_profile = $( '[name=job_payment_profile]' ).val();
		var job_user_name       = $( '[name=job_user_name]' ).val();
        var job_customer_name   = $( '[name=job_customer_name]' ).val();
        var job_property_name   = $( '[name=job_property_name]' ).val();
        var select_service_id   = $( this ).data('id');
        var select_service_name = $( this ).prop('name');	
        var job_start           = $( '[name=job_start]' ).val();
        var job_end             = $( '[name=job_end]' ).val();
        var job_complete        = $( '[name=job_complete]' ).val();

        load_page('job', {
            'task' 			     : 'addedit',
            'JSjob_id' 	         : job_id,
            'job_user_id' 		 : job_user_id,
            'job_customer_id' 	 : job_customer_id,
            'job_property_id' 	 : job_property_id,
            'job_user_name' 	 : job_user_name,
            'job_customer_name'  : job_customer_name,
            'job_property_name'  : job_property_name,
            'service_id' 	     : select_service_id,
            'service_name'       : select_service_name,
			'job_profile_id'     : job_profile_id,
			'job_adn_profile'    : job_adn_profile,
			'job_payment_profile': job_payment_profile,
            'job_start'          : job_start,
            'job_end'            : job_end,
            'job_complete'       : job_complete
            
        }, job.form_actions );

    } );

	});
</script>

<?php $select_services_addedit = ob_get_clean(); ?>


<?php ob_start(); 
//OPEN JOB ADD-EDIT PAGE
?>
<div class="button-header">
	<input type="button" value="Back" class="back_add_edit">
</div><!-- /.button-header -->
<br>
<div class="button-header">
	<input type="button" value="Complete Job" class="complete_job">
	<input type="button" value="Print Job" class="print_job" data-function="print_job" style="position: absolute;right: 10px;">
</div><!-- /.button-header -->

<div class="errors"></div>
%OPEN_JOB_CUSTOMER_CONTENT%
<br>
%OPEN_JOB_CONTENT%

<script type="text/javascript">
    $('.float_only').keypress(function(event) {
      if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
        event.preventDefault();
      }
    });

	$( ".print_job" ).off().on( 'click', function( e ) {
		e.preventDefault();

        if ( e.handled !== true ) {
			var job_id = $( '[name=job_id]' ).val();
			window.open( '/handlers/tcpdf/job_print.php?task=printjob&job_idtr=' + job_id ).focus();
        }
	});

	
</script>
<?php $open_job_addedit = ob_get_clean(); ?>

<?php ob_start(); 
//JOBS MAPS
?>

<div class="button-header">
	<input type="button" value="Back" class="back_maps">
</div>

	<div id="map"></div>
		<div id="sidebar">
			<p>Total Distance: <span id="total"></span></p>
		<div id="panel"></div>
	</div>


<script
      src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCx5NsPi4xRFrC-ibjsm_mmJ8B0MZrrsNg&callback=initMap&v=weekly"
      defer
></script>

<script type="text/javascript">

	

	$(".back_maps").off().on('click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			e.handled = true;
			back_page();
		}
	});

	function initMap() {
	
    const map = new google.maps.Map(document.getElementById("map"), {
      zoom: 4,
      center: { lat: -24.345, lng: 134.46 }, // Australia.
    });
    const directionsService = new google.maps.DirectionsService();
    const directionsRenderer = new google.maps.DirectionsRenderer({
      draggable: false,
      map,
      panel: document.getElementById("panel"),
    });
  
    directionsRenderer.addListener("directions_changed", () => {
      const directions = directionsRenderer.getDirections();
  
      if (directions) {
        computeTotalDistance(directions);
      }
    });
    displayRoute(
      "12040 N 111th Ave, Youngtown, AZ 85363, USA",
      "12040 N 111th Ave, Youngtown, AZ 85363, USA",
    directionsService,
    directionsRenderer
    );
  }
  
  function displayRoute(origin, destination, service, display) {
    service

      .route({
        origin: origin,
        destination: destination,
        optimizeWaypoints: true,
        waypoints: [ 
		<?php 
			echo $job_address;
		?>
        ],
        travelMode: google.maps.TravelMode.DRIVING,
        avoidTolls: true,
      })
      .then((result) => {
        display.setDirections(result);
      })
      .catch((e) => {
        alert("Could not display directions due to: " + e);
      });
  }
  
  function computeTotalDistance(result) {
    let total = 0;
    const myroute = result.routes[0];
  
    if (!myroute) {
      return;
    }
  
    for (let i = 0; i < myroute.legs.length; i++) {
      total += myroute.legs[i].distance.value;
    }
  
    total = total / 1000;
    document.getElementById("total").innerHTML = total + " km";
  }
  
  window.initMap = initMap;
</script>

<?php $job_maps = ob_get_clean(); ?>