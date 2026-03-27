<?php ob_start(); 
// REPORT INDEX PAGE
?>



<div class="errors"></div>
%FORM_CONTENT%

<!-- Jobs Completed -->
<div class="form" data-form="completed_tabs" style="margin-top: 10px;">	
<div class="elements content-overdue ">
<span class="page_nav" data-name="page-container">%PAGES%</span>
			%TABLE_REPORT_COMPLETED%
		</div>
	<!-- </div> -->
</div>


<?php $content_index = ob_get_clean(); ?>
