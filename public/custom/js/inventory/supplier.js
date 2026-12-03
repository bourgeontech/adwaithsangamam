$(function() {
    
    
    var setStatusSupplierUrl = $('#setstatus-supplier-url').val();
    var token = $('meta[name="csrf-token"]').attr('content');
   

      $( ".setStatus" ).change(function( event ) {
            var supplier_id = $(this).data('id'); 
            var type,message;        
            $.ajax({
                type: "GET",
                dataType: "json",
                url: setStatusSupplierUrl,
                data: {'supplier_id': supplier_id},
                beforeSend : function(){
                    $('.save-indicator-'+supplier_id).html('<div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div><small class="ml-2 text-primary">Saving...Please Wait!</small>');
                },
                success: function(data){
                    $('.save-indicator'+data.supplier_id).html('');
                    if(data.status == true){
                        type = 'success';
                        message = data.message;
                    }
                    else{
                        type = 'danger';
                        message = data.message;
                    }
                    Swal.mixin({
                        toast: !0,
                        position: "top-end",
                        showConfirmButton: !1,
                        timer: 3e3,
                        timerProgressBar: !0,
                        onOpen: function(t) {
                            t.addEventListener("mouseenter", Swal.stopTimer), t.addEventListener("mouseleave", Swal.resumeTimer)
                        }
                    }).fire({
                        icon: type,
                        title: message
                    });

                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                    
                }
            });
      });
    
});