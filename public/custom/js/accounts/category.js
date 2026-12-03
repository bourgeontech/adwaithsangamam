$(function() {
    
    
    var saveAssetcategoryUrl = $('#save-asset_category-url').val();
    var token = $('meta[name="csrf-token"]').attr('content');
   

    $( "#add-asset_category-model" ).submit(function( event ) {
        event.preventDefault();
        var payload = {
            name : $('#category-name').val(),
            _token: token, 
        }
        $.ajax({
            url: saveAssetcategoryUrl,
            data: payload,
            type: "POST",
            beforeSend : function(){
                $('#save-indicator').html('<div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div><small class="ml-2 text-primary">Saving...Please Wait!</small>');
            },
        }).done(function(res) {
            var type = "success";
            var message = "Category has been saved";
            $('#save-indicator').html('');
            setTimeout(() => {
                $('#category-name').val('');
                $('#exampleModalSmall').modal('toggle');
                toastMe(type,message);
                location.reload();
            }, 1000);
        }).fail(function(err) {
            $('#save-indicator').html('');
            for (var [ el, message ] of Object.entries(err.responseJSON.errors)) {
                $('#category-' + el).addClass('is-invalid');
                $('#category-' + el +'-msg').text(message);
            }
        });
      });

      
      // Open Edit Modal
      $( ".edit" ).click(function( event ) {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var action = $(this).data('url');
        $("#editcategory-name" ).val(name);
        $("#edit-asset_category-model").attr('action',action);
        $('#editCategoryModal').modal('toggle');
      });


      // Update
      $( "#edit-asset_category-model" ).submit(function( event ) {
        event.preventDefault();
        var payload = {
            name : $('#editcategory-name').val(),
            _token: token, 
        }
        $.ajax({
            url: $("#edit-asset_category-model").attr('action'),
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
                $('#editcategory-name').val('');
                $('#editCategoryModal').modal('toggle');
                location.reload();
            }, 1000);
        }).fail(function(err) {
            $('#save-indicator').html('');
            for (var [ el, message ] of Object.entries(err.responseJSON.errors)) {
                $('#editcategory-' + el).addClass('is-invalid');
                $('#editcategory-' + el +'-msg').text(message);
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