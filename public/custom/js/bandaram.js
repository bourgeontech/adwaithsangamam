$(function() {
    
    
    var saveBandaramUrl = $('#save-bandaram-url').val();
    var token = $('meta[name="csrf-token"]').attr('content');
   

    $( "#add-bandaram-model" ).submit(function( event ) {
        event.preventDefault();
        var payload = {
            name : $('#bandaram-name').val(),
            _token: token, 
        }
        $.ajax({
            url: saveBandaramUrl,
            data: payload,
            type: "POST",
            beforeSend : function(){
                $('#save-indicator').html('<div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div><small class="ml-2 text-primary">Saving...Please Wait!</small>');
            },
        }).done(function(res) {
            var type = "success";
            var message = "Bandaram has been saved";
            $('#save-indicator').html('');
            setTimeout(() => {
                $('#bandaram-name').val('');
                $('#exampleModalSmall').modal('toggle');
                toastMe(type,message);
                location.reload();
            }, 1000);
        }).fail(function(err) {
            $('#save-indicator').html('');
            for (var [ el, message ] of Object.entries(err.responseJSON.errors)) {
                $('#bandaram-' + el).addClass('is-invalid');
                $('#bandaram-' + el +'-msg').text(message);
            }
        });
      });

      
      // Open Edit Modal
      $( ".edit" ).click(function( event ) {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var action = $(this).data('url');
        $("#editbandaram-name" ).val(name);
        $("#edit-bandaram-model").attr('action',action);
        $('#editBandaramModal').modal('toggle');
      });


      // Update
      $( "#edit-bandaram-model" ).submit(function( event ) {
        event.preventDefault();
        var payload = {
            name : $('#editbandaram-name').val(),
            _token: token, 
        }
        $.ajax({
            url: $("#edit-bandaram-model").attr('action'),
            data: payload,
            type: "PUT",
            beforeSend : function(){
                $('#save-indicator').html('<div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div><small class="ml-2 text-primary">Saving...Please Wait!</small>');
            },
        }).done(function(res) {
            var type = "success";
            var message = res.message;
            toastMe(type,message);
            $('#save-indicator').html('');
            setTimeout(() => {
                $('#editbandaram-name').val('');
                $('#editBandaramModal').modal('toggle');
                location.reload();
            }, 1000);
        }).fail(function(err) {
            $('#save-indicator').html('');
            for (var [ el, message ] of Object.entries(err.responseJSON.errors)) {
                $('#editbandaram-' + el).addClass('is-invalid');
                $('#editbandaram-' + el +'-msg').text(message);
            }
        });
      });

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
    
});