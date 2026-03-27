report = {};

report.init_actions = function () {

	// search_job_completed
// Click event for adding new customer
$(".search_job_completed").off().on( 'click', function( e ) {
	e.preventDefault();
	e.stopPropagation();

	var start_date_complete = $( '[name=start_job_completed]' ).val();
	var end_job_completed	= $( '[name=end_job_completed]' ).val();
	var assigned_user	    = $( '[name=user]' ).val();

		if ( e.handled !== true ) {
			load_page('report/job', {

				'start' : start_date_complete,
				'end'   : end_job_completed,
				'user'  : assigned_user,
				'search_job': true
		
			},report.init_actions  );

			e.handled = true;
		}

} );

$( ".export_csv" ).off().on( 'click', function( e ) {
	e.preventDefault();
	e.stopPropagation();

	if ( e.handled !== true ) {

	var start_date_complete = $( '[name=start_job_completed]' ).val();
	var end_job_completed	= $( '[name=end_job_completed]' ).val();
	var assigned_user	    = $( '[name=user]' ).val();


		window.open( '/handlers/report/export_csv.php?task=export_csv&start=' + start_date_complete + '&end=' + end_job_completed + '&user=' + assigned_user ).focus();
	}
});

jQuery('#start_job_completed').datetimepicker({
	onShow:function( ct ){
		this.setOptions({
		//    maxDate:jQuery('#endjob').val()?jQuery('#endjob').val():false
		})
	},
});

jQuery('#end_job_completed').datetimepicker({
	onShow:function( ct ){
		this.setOptions({
			// minDate:jQuery('#startjob').val()?jQuery('#startjob').val():false
		})
	},
});

}

report.form_actions = function () {	

}











