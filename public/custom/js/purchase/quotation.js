$(function() {

    var token = $('meta[name="csrf-token"]').attr('content');
    var fetchSupplierUrl = $('#fetch-supplier-url').val();
    var saveSupplierUrl = $('#save-supplier-url').val();
    var fetchProductUrl = $('#fetch-product-url').val();
    var saveSalesQuotationUrl = $('#save-purchase_quotation-url').val();
    
    var category_id = $('#category_id').val();  

    // Search Supplier
    $("#search-supplier").autocomplete({
        source: function( request, response ) {
            $.ajax({
                url: fetchSupplierUrl,
                type: 'post',
                dataType: "json",
                data:{
                    _token: token, 
                    search:request.term
                },
                beforeSend: function() {
                    $('#search-indicator-supplier').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                },
                success: function( data ) {
                    console.log(data);
                    if(data.length > 0){
                        response( data );
                    }
                    else{
                        $('#search-supplier').val('');
                        $('#search-indicator-supplier').html('<small class="text-danger">No Data Found!</small>');
                        return false;
                    }
                }
            });
        },
        select: function (event, ui) {
            $(event.target).hasClass('is-invalid') ? $(event.target).removeClass('is-invalid') : ''
            $('.validation-errors.supplier_id').remove()
            setSupplier(ui.item);
            $('#search-indicator-supplier').html('');
            return false;
        }
    });

    function setSupplier(data){
        var empty = '';
        var html = `<div class="d-flex align-items-center mt-2 mb-2 card card-body" >
                        <div class="ms-0 align-self-center">
                            <input type="hidden" name="supplier_id[]" class="supplier_id[]" value="${data.id}" />
                            <h4 class="mt-0 mb-1">${data.name}</h4>
                            <p class="mb-0 text-muted"><i class="fas fa-phone"></i>${data.mobile ? data.mobile : empty }</p>
                            <p class="mb-0 text-muted"><i class="far fa-envelope"></i>${data.email_address ? data.email_address : empty }</p><hr>
                            <p class="mb-0 text-muted">${data.address_line_1 ? data.address_line_1 : empty }</p>
                            <p class="mb-0 text-muted">${data.address_line_2 ? data.address_line_2 : empty }</p>
                            <p class="mb-0 text-muted">${data.city ? data.city : empty }, ${ data.state ? data.state : empty }</p>
                            <p class="mb-0 text-muted">PIN : ${ data.pincode ? data.pincode : empty }</p>
                        </div>
                    </div>`;

        if(data.payment_terms){
            data.payment_terms.forEach(term => {
                $('#payment_term_id').append(`<option value="${term.id}">${term.heading}</option>`)
            });      
        }    

        $('#supplier-placeholder').append(html);
        $("#search-supplier").val('');
        $('#search-product').focus();
    }

    let isContentVisible = false;
    $('#change-supplier').click(function(){
        $('.supplier-add-search').toggle();

        if (isContentVisible) {
            $(this).text("Change Supplier");
        } else {
            $(this).text("Cancel");
        }

        isContentVisible = !isContentVisible;

    });

    // Search Product
    $("#search-product").autocomplete({
        source: function( request, response ) {
            $.ajax({
                url: fetchProductUrl,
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

    // Add Product into List
    function setProduct(data){
        var rowindex;
        if(data){
            var newRow = $("<tr>");
            var cols = `<td> <input hidden name="product_id" value="${data.id}" /><span>${data.name}</span></td>
                        <td> <input type="text" name="qty" value="1" class="form-control qty number_field"> </td>
                        <td>
                            <select name="unit_id" class="form-select unit"></select>
                        </td>
                        <td class="text-end"><button type="button" class="btn btn-danger remove">-</button></td>`

            newRow.append(cols);
            $("table#product-list tbody").prepend(newRow);

            data.units.forEach(unit => {
                newRow.find('select').append(`<option value="${unit.id}">${unit.symbol}(${unit.name.toLowerCase()})</option>`)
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

    //Get value of category on change
    $('#category_id').on('change', (e) => {
        category_id = e.target.value
    });


    // Save Quotation
    const getFormData = () => {

        console.log($('.supplier_id').val());
        const tbody = document.querySelector('table tbody');
        const rows = tbody.querySelectorAll('tr');
        const formData = {};

        const suppliers = $("input[name='supplier_id[]']").map(function() {
            return $(this).val();
        }).get();

        //const suppliers = JSON.stringify(supplierData);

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

            const unit = row.querySelector('.unit')
            const name = unit.name;
            const value = unit.value;
            formData[i][name] = value
        });

        // Convert the formData object to a JSON string
        const jsonString = JSON.stringify(formData);

        
        let payload = {
            '_token': token,
            'purchase_quotation' : { 
                'rfq_date': $('#quotation_date').val(),
                'rfq_no': $('#quotation_no').val(),
                'branch_id': $('#branch_id').val(),
                'client_notes' : CKEDITOR.instances['client-notes'].getData()
            },
            'suppliers': suppliers,
            'details': JSON.parse(jsonString)
        }

        return payload;
    }

    const submitForm = () => {
        const payload = getFormData();
        axios.post(saveSalesQuotationUrl, payload)
                .then(response => {
                    toastr.success('Sucessfully created the quotation.');
                    window.location.replace('/purchase/quotation/'+response.data.id);
                })
            .catch(error => {
                if (error.response.status === 422) {
                    // Clear any previous error messages
                    $('#supplier-error').text('');
                    $('#product-error').text('');
                    $('#quotation-no-error').text('');
                    $('#branch-error').text(''); // Clear branch error message
    
                    // Loop through the validation errors and display them
                    $.each(error.response.data.errors, function (key, value) {
                        if (key === 'suppliers') {
                            // Customer error
                            $('#search-supplier').addClass('is-invalid');
                            $('#supplier-error').text(value[0]); // Display the customer error
                        } else if (key === 'details') {
                            // Product error
                            $('#product-error').text(value[0]); // Display the product error
                        } else if (key === 'purchase_quotation.rfq_no') {
                            // Quotation number error
                            $('#quotation_no').addClass('is-invalid');
                            $('#quotation-no-error').text(value[0]); // Display the quotation number error
                        } else if (key === 'purchase_quotation.branch_id') {
                            // Branch error
                            $('#branch_id').addClass('is-invalid');
                            $('#branch-error').text(value[0]); // Display the branch error
                        }
                    });
                }
            });
    }

    const updateSalesQuotation = () => {
        const payload = getFormData();
        axios.put(saveSalesQuotationUrl, payload)
                .then(function(response) {
                    // Handle success
                    toastr.success('Sucessfully updated the quotation.');
                    window.location.replace('/purchase/quotation/'+response.data.id);
                })
                .catch(function(error) {
                    // Handle error
                    if (error.response.status === 422) {
                        // Clear any previous error messages
                        $('#supplier-error').text('');
                        $('#product-error').text('');
                        $('#quotation-no-error').text('');
                        $('#branch-error').text(''); // Clear branch error message
        
                        // Loop through the validation errors and display them
                        $.each(error.response.data.errors, function (key, value) {
                            if (key === 'suppliers') {
                                // Customer error
                                $('#search-supplier').addClass('is-invalid');
                                $('#supplier-error').text(value[0]); // Display the customer error
                            } else if (key === 'details') {
                                // Product error
                                $('#product-error').text(value[0]); // Display the product error
                            } else if (key === 'purchase_quotation.rfq_no') {
                                // Quotation number error
                                $('#quotation_no').addClass('is-invalid');
                                $('#quotation-no-error').text(value[0]); // Display the quotation number error
                            } else if (key === 'purchase_quotation.branch_id') {
                                // Branch error
                                $('#branch_id').addClass('is-invalid');
                                $('#branch-error').text(value[0]); // Display the branch error
                            }
                        });
                    }
                });
               
                
    }

    $('#saveBillBtn').on('click', () => {
        submitForm();
    })

    $('#updateBillBtn').on('click', () => {
        Swal.fire({
            title: "Are you sure?",
            text: "Do you want to save changes?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, Save Changes!",
            cancelButtonText: "No, cancel!",
        }).then((result) => {
            console.log(result)
            if (result.value === true) {
                updateSalesQuotation();
            }
        });
    });

    
});