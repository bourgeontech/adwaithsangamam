$(function() {

    digi();
    

    var token = $('meta[name="csrf-token"]').attr('content');
    
    /* Delete Function Starts */

    $("body").on("click",".delete",function(){
        var action = $(this).data('url');
        var id = $(this).data('id');
        Swal.fire({
            title: "Are you sure?",
            text: "You will not be able to recover this data!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '$success',
            cancelButtonColor: '$danger',
            confirmButtonText: 'Yes, delete it!'
        }).then(function (willDelete) {
            if (willDelete.value == true) {
                $('body').html("<form class='form-inline remove-form' method='post' action='"+action+"'></form>");
                $('body').find('.remove-form').append('<input name="_method" type="hidden" value="delete">');
                $('body').find('.remove-form').append('<input name="_token" type="hidden" value="'+token+'">');
                $('body').find('.remove-form').append('<input name="id" type="hidden" value="'+id+'">');
                $('body').find('.remove-form').submit();
            } else {
                Swal.fire({
                    title: 'Cancelled',
                    icon: "error",
                });
            }
        });
    });

    /* Delete Function Ends */

    /* Set Status Function Starts */
    $("body").on("change",".setStatus",function(){
        var action = $(this).data('url');
        var id = $(this).data('id');
        var type,message;  
        Swal.fire({
            title: "Are you sure?",
            text: "",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '$success',
            cancelButtonColor: '$danger',
            confirmButtonText: 'Yes, Proceed!'
        }).then(function (input) {
            if (input.value == true) {
                $.ajax({
                    type: "GET",
                    dataType: "json",
                    url: action,
                    data: {'id': id},
                    beforeSend : function(){
                        $('.save-indicator-'+id).html('<div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div><small class="ml-2 text-primary">Saving...Please Wait!</small>');
                    },
                    success: function(data){
                        $('.save-indicator'+data.id).html('');
                        if(data.status == true){
                            type = 'success';
                            message = data.message;
                        }
                        else{
                            type = 'danger';
                            message = data.message;
                        }

                        toastMe(type,message)
    
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                        
                    }
                });
            } else {
                Swal.fire({
                    title: 'Cancelled',
                    icon: "error",
                });
            }
        });
    });
    /* Disable Function Ends */


    function toastMe(type,message){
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
    }

    function digi() {
        var date = new Date(),
            hour = date.getHours(),
            minute = checkTime(date.getMinutes()),
            ss = checkTime(date.getSeconds()),
            current_time;
      
        function checkTime(i) {
          if( i < 10 ) {
            i = "0" + i;
          }
          return i;
        }
      
        if ( hour > 12 ) {
            hour = hour - 12;
            if ( hour == 12 ) {
            hour = checkTime(hour);
            current_time = hour+":"+minute+":"+ss+" AM";
            }
            else {
            hour = checkTime(hour);
            current_time = hour+":"+minute+":"+ss+" PM";
            }
        }
        else {
            current_time = hour+":"+minute+":"+ss+" AM";;
        }
        $('body #tt').text(current_time);
        var time = setTimeout(digi,1000);
      }

});