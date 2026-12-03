$(function() {
    console.log("inn")
    // Search Product
    var fetchProductUrl = $('#fetch-product-url').val();
    var fetchProductWarehouseStockUrl = $('#fetch-product-warehouse-stock-url').val();
    var token = $('meta[name="csrf-token"]').attr('content');


    $("#product-search").autocomplete({
        source: function( request, response ) {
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
                        $('#search-product').val('');
                        $('#search-indicator-product').html('<small class="text-danger">No Data Found!</small>');
                        return false;
                    }
                }
            });
        },
        select: function (event, ui) {
            setProduct(ui.item);
            $('#search-indicator-product').html('');
            return false;
        }
    });

    function setProduct(data){
        $("#product_id").val(data.id);
        console.log(data)
        $("#unit_id").val(data.unit_id);
        
       
    }

    $('body').on('change','#warehouse_id',function(){
        var warehouse_id = $(this).val();
        var product_id = $('#product_id').val();
        $.ajax({
            url:fetchProductWarehouseStockUrl,
            type: 'post',
            dataType: "json",
            data:{
                _token: token, 
                warehouse_id:warehouse_id,
                product_id:product_id
            },
            beforeSend: function() {
                $('#product-placeholder').html('')
                $('#search-indicator-product').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
            },
            success: function( data ) {
                $("#available_stock").text(data);
            }
        });

        
    });

    
    
});