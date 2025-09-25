setTimeout(function(){
	$('.alert_success').slideUp(100);
},2000);


setTimeout(function(){
	$('.alert_error').slideUp(100);
},2000);

// Soft Delete Modal code
$(document).ready(function(){
	$(document).on("click", "#softDelete", function(){
		var sdeleteID = $(this).data('id');
		$(".modal_body #smodal_id").val(sdeleteID);
	});


	$(document).on("click", "#restore", function(){
		var restoreID = $(this).data('id');
		$(".modal_body #rmodal_id").val(restoreID);
	});

	$(document).on("click", "#delete", function(){
		var deleteID = $(this).data('id');
		$(".modal_body #pmodal_id").val(deleteID);
	});
});

// For Datatabel
// $(document).ready( function () {
//     $('#myTable').DataTable();
// } );

var table = $("#datatable").DataTable({
   "paging": true,
   "ordering":  true,
   "searching": true
});