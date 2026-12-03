$(function() {
    
    
    var saveInventorycategoryUrl = $('#save-inventory_category-url').val();
    var importInventorycategoryUrl = $('#import-category-url').val();
    var token = $('meta[name="csrf-token"]').attr('content');
   

    $( "#add-inventory_category-model" ).submit(function( event ) {
        event.preventDefault();
        var payload = {
            name : $('#category-name').val(),
            _token: token, 
        }
        $.ajax({
            url: saveInventorycategoryUrl,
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
        $("#edit-inventory_category-model").attr('action',action);
        $('#editCategoryModal').modal('toggle');
      });


      // Update
      $( "#edit-inventory_category-model" ).submit(function( event ) {
        event.preventDefault();
        var payload = {
            name : $('#editcategory-name').val(),
            _token: token, 
        }
        $.ajax({
            url: $("#edit-inventory_category-model").attr('action'),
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



    // Basic
    $('.dropify').dropify();

    // Used events
    var drEvent = $('#input-file-now').dropify();

    // Select the file input element
    const fileInput = document.getElementById('input-file-now');
    const uploadIndicator = document.getElementById('upload-indicator');
    const progressBar = document.querySelector('.progress-bar');
    // Listen for changes in the file input
    fileInput.addEventListener('change', function (event) {
        const selectedFile = event.target.files[0]; // Get the selected file
        if (selectedFile) {
            // Create a FormData object and append the file to it
            const formData = new FormData();
            formData.append('file', selectedFile);

            // Show the upload indicator
            uploadIndicator.style.display = 'block';

            // Make a POST request using Axios
            axios.post(importInventorycategoryUrl, formData, {
                onUploadProgress: progressEvent => {
                    // Calculate and update the progress for a progress bar
                    const progress = (progressEvent.loaded / progressEvent.total) * 100;
                    progressBar.style.width = `${progress}%`;
                },
            })
            .then(response => {
                // Handle success
                uploadIndicator.style.display = 'none'; 
                progressBar.style.width = '0';
                drEvent.dropify('clear');
                toastr.success('File uploaded successfully!');
                window.location.replace('/inventory_categories');
            })
            .catch(error => {
                // Handle error
                uploadIndicator.style.display = 'none'; 
                progressBar.style.width = '0';
                drEvent.dropify('clear');
                console.error('Error uploading file:', error);
            });
        }
    });



    
});