$(function() {
    console.log("inn")
    // Search pooja
    var fetchPoojaUrl = $('#fetch-pooja-url').val();
    var fetchProductUrl = $('#fetch-product-url').val();
    var fetchUnitUrl = $('#fetch-unit-url').val();
    var token = $('meta[name="csrf-token"]').attr('content');
    var row_count = 1;
    

    $("#pooja-search").autocomplete({
        source: function( request, response ) {
            $.ajax({ 
                url: fetchPoojaUrl,
                type: 'post',
                dataType: "json",
                data:{
                    _token: token, 
                    search: request.term
                },
                beforeSend: function() {
                    $('#pooja-placeholder').html('')
                    $('#search-indicator-pooja').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                },
                success: function( data ) {
                    if(data.length > 0){
                        response( data );
                    }
                    else{
                        $('#search-pooja').val('');
                        $('#search-indicator-pooja').html('<small class="text-danger">No Data Found!</small>');
                        return false;
                    }
                }
            });
        },
        select: function (event, ui) {
            setPooja(ui.item);
            $('#search-indicator-pooja').html('');
            return false;
        }
    });

    function setPooja(data){
        $("#pooja_id").val(data.id);
    }



    $(".product-search-0").autocomplete({
        source: function( request, response ) {
            $.ajax({
                url: fetchProductUrl,
                type: 'post',
                dataType: "json",
                data:{
                    _token: token, 
                    search:request.term
                },
                beforeSend: function() {
                    $('#product-placeholder').html('')
                    $('#search-indicator-product').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                },
                success: function( data ) {
                    if(data.length > 0){
                        response( data );
                    }
                    else{
                     
                        return false;
                    }
                }
            });
        },
        select: function (event, ui) {
            rowindex = $(this).index();
            $.ajax({
              url: fetchUnitUrl,
              type: 'get',
              dataType: "json",
              data: { product_id: ui.item.id },
              beforeSend: function() {
                $('#pooja-placeholder').html('')
                $('#search-indicator-pooja').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
              },
              success: function( data ) {
                var options = $(".unit-0");
                console.log(options);
                $.each(data, function(key,val) {
                  options.append($("<option />").val(data[key].id).text(data[key].name));
                });
                options.val(ui.item.unit_id);
              }
            });
            $(".unit-0").val(ui.item.unit_id);
            $(".unit-name-0").text(ui.item.unit_name);
            $(".product-id-0").val(ui.item.id);
            $(".qty-0").focus();
            $('#search-indicator-product').html('');
            return false;
        },
        response: function(event, ui) {
            $.each(ui.content, function(index, item) {
                var unitText = "";
                if (item.unit_name) {
                    unitText = " (" + item.unit_name + ")";
                }
                item.label = item.name + unitText;
            });
        }
    });
    



    $('.add-row').click(function(){
        var newRow = $("<tr>");
        var cols = '';
        cols += '<td><input type="text" class="form-control product-search-'+row_count+'" value="" /><input type="hidden" class="product-id-'+row_count+'" value="" name="product_id[]"/> <span class="search-indicator-product"></span></td>';
        cols += '<td><input type="text" class="form-control qty-'+row_count+'" size="3" name="quantity[]" value="1"/><input type="hidden" class="qty-'+row_count+'" value=""/></td>';
        cols += '<td><select name="unit_id[]" class="form-select unit-'+row_count+'"><option  value="">Select Unit</option></select></td>';
        
        cols += '<td><button type="button" class="btn btn-danger remove-row">-</button></td>';
        newRow.append(cols);
        $("table#product-list tbody").append(newRow);
        rowindex = newRow.index();  
        
        $("table#product-list tbody .product-search-"+row_count).autocomplete({
            source: function( request, response ){
                $.ajax({
                    url:fetchProductUrl,
                    type: 'post',
                    dataType: "json",
                    data:{
                        _token: token, 
                        search:request.term
                    },
                    beforeSend: function() {
                        $('#product-placeholder').html('')
                        $('#search-indicator-product').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                    },
                    success: function( data ) {
                        if(data.length > 0){
                            response( data );
                        }
                        else{
                            
                            return false;
                        }
                    }
                });
            },
            select: function (event, ui) {
                 var unitSelect = $(this).closest('tr').find('select');
                 $.ajax({
                    url: fetchUnitUrl,
                    type: 'get',
                    dataType: "json",
                    data: { product_id: ui.item.id },
                    beforeSend: function() {
                        $('#pooja-placeholder').html('')
                        $('#search-indicator-pooja').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                    },
                    success: function( data ) {
                        unitSelect.html('<option value="">Select Unit</option>');
                        $.each(data, function(key,val) {
                            unitSelect.append($("<option />").val(data[key].id).text(data[key].name));
                        });
                        unitSelect.val(ui.item.unit_id);
                    }
                });

                console.log( $(this).closest('tr').find('.product-id-'+row_count));
                $(this).closest('tr').find('.product-id-'+row_count).val(ui.item.id);
                $(this).closest('tr').find('.unit-'+row_count).val(ui.item.unit_id).select();
                $(this).closest('tr').find('.qty-'+row_count).focus();
                row_count++;
                return false;
            }
        });
    });


    document.addEventListener("keydown", function(e) {
        if( e.keyCode == 107) {
             e.preventDefault();
             $('#search-pooja').focus();
        }
        if( e.keyCode == 13) {
            e.preventDefault();
            if($('#product-list .qty').is(':focus') == true){
                var rowindex = $("#product-list .qty").closest('tr').index();
                if(isNaN($('#product-list .qty').val())){
                    $('#product-list .qty').val(1);
                    toastr.warning("Non numeric characters are not allowed!");
                }
                else if($('#product-list .qty').val() < 1){
                    $('#product-list .qty').val(1);
                    toastr.warning("Minimum quantity is 1!");
                }
            }
            else if($('#product-list .unit').is(':focus') == true){
                var rowindex = $("#product-list .unit").closest('tr').index();
                $('#product-search').focus();
            } 
        }
        if( e.keyCode == 179) {
            e.preventDefault();
            console.log('F11');
        }
        if( e.keyCode == 123) {
            e.preventDefault();
            console.log('F12');
        }
    }, false); 

    

});