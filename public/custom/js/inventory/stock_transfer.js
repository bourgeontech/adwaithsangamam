$(function() {

    var token = $('meta[name="csrf-token"]').attr('content');
    var category_id = $('#category_id').val();  



    /**
     * Find product data of a row 
     * @param {*} rowindex 
     */
    function calculateRowProductData(rowindex){
        var rate = $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.rate').val();
        var discount = $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.discount').val();
        
        var sub_total = parseFloat(rate) - parseFloat(discount);
        
        $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.sub_total').val(sub_total.toFixed(2));

        calcGrandTotal();
    }

    /**
     * Display a product row
     * @param {*} data 
     */
    function setProduct(data){
        var rowindex;
        if(data){
            var newRow = $("<tr>");
            var cols = '';
            console.log(data);
            cols += '<td> <input hidden name="product_id" value="'+data.id+'" /><span>'+data.name+'</span> </td>'
            cols += '<td> <input type="text" name="qty" value="1" class="form-control qty number_field"> </td>'
            cols += '<td>'+
                        '<select name="unit_id" class="form-select unit"></select>'+
                    '</td>'

            cols += '<td class="text-end"><button type="button" class="btn btn-danger remove">-</button></td>'

            newRow.append(cols);
            $("table#product-list tbody").prepend(newRow);

            data.units.forEach(unit => {
                newRow.find('select').append('<option value="'+unit.id+'">'+unit.symbol+' ('+unit.name.toLowerCase()+')'+'</option>')
            });
            $('.number_field').on('input', function() {  this.value = this.value.replace(/[^0-9.]/g, '');});

            $('#search-product').val('');
            rowindex = newRow.index();
            $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').focus();
        }
        else{
            $('#search-indicator-product').html('<div class="text-danger">Something went wrong! Try again</div>');
        }
    }

    /**
     * Remove row 
     */
    $("table#product-list tbody").on("click", ".remove", function(event) {
        rowindex = $(this).closest('tr').index();
        $(this).closest("tr").remove();
        calcGrandTotal();
    });

    /**
     * Get value of category on change
     */
    $('#category_id').on('change', (e) => {
        category_id = e.target.value
    });




    /**
     * Search product and set product row
     */
    $("#search-product").autocomplete({
        source: function( request, response ) {
            $.ajax({
                url: '/stock_transfers/products/fetch',
                type: 'post',
                dataType: "json",
                data:{
                    _token: token, 
                    category_id:category_id,
                    search:request.term
                },
                beforeSend: function() {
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
            $(event.target).hasClass('is-invalid') ? $(event.target).removeClass('is-invalid') : ''
            $('.validation-errors.details').remove()

            setProduct(ui.item);
            $('#search-indicator-product').html('');
            return false;
        }
    });

    /**
     * Get form data
     * @returns payload
     */
    const getFormData = () => {
        const tbody = document.querySelector('table tbody');
        const rows = tbody.querySelectorAll('tr');
        const formData = {};

        rows.forEach(function(row, i) {
            // Create an empty object for the current row
            formData[i] = {};
            const inputs = row.querySelectorAll('input');

            inputs.forEach((input) => {
                // Get the input's name and value and add it to the current row object
                const name = input.name;
                const value = input.value;
                input.hasAttribute('name') ?
                    formData[i][name] = value : '';
            });

            const selects = row.querySelectorAll('select');
            selects.forEach((select) => {
                // Get the select's name and value and add it to the current row object
                const name = select.name;
                const value = select.value;
                select.hasAttribute('name') ?
                    formData[i][name] = value : '';
            });
        });

        // Convert the formData object to a JSON string
        const jsonString = JSON.stringify(formData);


        let payload = {
            '_token': token,
            'stock_transfer': {
                'to_warehouse_id': $('#to_warehouse_id').val(),
                'from_warehouse_id': $('#from_warehouse_id').val(),
                'issue_no': $('#issue_no').val(),
                'issue_date': $('#issue_date').val(),
            },
            'details': JSON.parse(jsonString),
        }

        return payload;
    }


    /**
     * On clicking save button, submit form
     */
    $('#saveBtn').on('click', () => {
        $.ajax({
            url: '/stock_transfers/store',
            type: 'post',
            dataType: 'json',
            data: getFormData(),
            success: function(data, status, xhr) {
                if(xhr.status == 200 ) {
                    toastr.success('Sucessfully created stock transfer.')
                    window.location.href = '/stock_transfers';
                } 
            },
            error: function (xhr) {
                $('.validation-errors').html('');

                $.each(xhr.responseJSON.errors, function(key,value) {
                    let details = key.match(/details\.(\d+)\.(.*)/);

                    if (details) {
                        let index = details[1];
                        var name = details[2];
                        let actualFieldName = `data[${index}][${name}]`;
                        let row = $('tbody tr').eq(index)
                        var input = row[0].querySelector(`[name="${name}"]`)
                        $(input).addClass('is-invalid')
                        $(input).parent().append('<span class="validation-errors error">'+value+'</span>');
                    
                    } else if (key.match(/\.(\w+)$/)) {
                        name = key.match(/\.(\w+)$/)[1]
                        input = (name == 'supplier_id' ? $('#search-supplier') : $('#purchase_invoice_no'))
                        $(input).addClass('is-invalid')
                        $(input).parent().append('<span class="validation-errors error '+name+'">'+value+'</span>');
                    
                    }
                    else {
                        $(`[name="${key}"]`).addClass('is-invalid')
                        key == 'details' ? (toastr.warning(value), $('#search-product').focus()) : ''
                    }

                }); 
            },
        });
    })

})