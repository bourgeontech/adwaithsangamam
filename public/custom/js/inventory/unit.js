$(function() {
    
    
    var saveInventoryunitUrl = $('#save-inventory_unit-url').val();
    var token = $('meta[name="csrf-token"]').attr('content');
    var type,message;
    var baseUnitFlag = 0;

    $( "#add-inventory_unit-model" ).submit(function( event ) {
        event.preventDefault();

        var payload = {
            name : $('#unit-name').val(),
            symbol : $('#symbol').val(),
            conversion_ratio : $('#conversion_ratio').val(),
            is_base_unit : baseUnitFlag,
            base_unit_id : $('#base_unit').val(),
            _token: token, 
        }
        $.ajax({
            url: saveInventoryunitUrl,
            data: payload,
            type: "POST",
            beforeSend : function(){
                $('#save-indicator').html('<div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div><small class="ml-2 text-primary">Saving...Please Wait!</small>');
            },
        }).done(function(res) {
            type = "success";
            message = "Unit has been created";
            toastMe(type,message);
            $('#save-indicator').html('');
            setTimeout(() => {
                $('#unit-name').val('');
                $('#exampleModalSmall').modal('toggle');
                location.reload();
            }, 1000);
        }).fail(function(err) {
            $('#save-indicator').html('');
            for (var [ el, message ] of Object.entries(err.responseJSON.errors)) {
                $('#unit-' + el).addClass('is-invalid');
                $('#unit-' + el +'-msg').text(message);
            }
        });
    });

      
      // Open Edit Modal
      $( ".edit" ).click(function( event ) {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var symbol = $(this).data('symbol');
        var conversion_ratio = $(this).data('conversion_ratio');
        var base_unit = $(this).data('base_unit');
        var is_base_unit = $(this).data('is_base_unit');
        
        var action = $(this).data('url');
        $("#editunit-name" ).val(name);
        $("#editunit-symbol" ).val(symbol);
        $("#editunit-conversion_ratio" ).val(conversion_ratio);
        $("#editunit-base_unit" )[0].options.forEach(element => {
            element.value == base_unit ? $(element).prop('selected', true) : ''
        });

        is_base_unit == 1 ? ( $("#editunit-is_base_unit" ).prop('checked', true),  $("#editunit-base_unit").addClass('d-none')) : ($("#editunit-is_base_unit" ).prop('checked', false),  $("#editunit-base_unit").removeClass('d-none'));
        $("#edit-inventory_unit-model").attr('action',action);
        $('#editUnitModal').modal('toggle');
      });


      // Update
      $( "#edit-inventory_unit-model" ).submit(function( event ) {
        event.preventDefault();
        var payload = {
            name : $('#editunit-name').val(),
            symbol : $('#editunit-symbol').val(),
            conversion_ratio : $('#editunit-conversion_ratio').val(),
            is_base_unit : baseUnitFlag,
            base_unit_id : $('#editunit-base_unit').val(),
            _token: token, 
        }
        $.ajax({
            url: $("#edit-inventory_unit-model").attr('action'),
            data: payload,
            type: "PUT",
            beforeSend : function(){
                $('#save-indicator').html('<div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div><small class="ml-2 text-primary">Saving...Please Wait!</small>');
            },
        }).done(function(res) {
            type = "success";
            message = "Unit has been updated";
            toastMe(type,message);
            $('#save-indicator').html('');
           console.log(res);
            setTimeout(() => {
                $('#editunit-name').val('');
                $('#editUnitModal').modal('toggle');
                location.reload();
            }, 1000);
        }).fail(function(err) {
            $('#save-indicator').html('');
            for (var [ el, message ] of Object.entries(err.responseJSON.errors)) {
                $('#editunit-' + el).addClass('is-invalid');
                $('#editunit-' + el +'-msg').text(message);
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
    
    $('#is_base_unit').on('change', (e) => {
        console.log(e);
        e.target.checked ? ($('#base_unit').addClass('d-none'), baseUnitFlag=1) : ($('#base_unit').removeClass('d-none'), baseUnitFlag=0)
    })

    $('#editunit-is_base_unit').on('change', (e) => {
        console.log(e);
        e.target.checked ? ($('#editunit-base_unit').addClass('d-none'), baseUnitFlag=1) : ($('#editunit-base_unit').removeClass('d-none'), baseUnitFlag=0)
    })
    
});