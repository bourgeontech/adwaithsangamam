$(function() {

    var token = $('meta[name="csrf-token"]').attr('content');
    var fetchSupplierUrl = $('#fetch-supplier-url').val();
    var fetchSingleSupplierUrl = $('#fetch-single-supplier-url').val();
    var saveSupplierUrl = $('#save-supplier-url').val();
    var fetchProductUrl = $('#fetch-product-url').val();
    var fetchRfqUrl = $('#fetch-rfq-url').val();
    var fetchSingleRfqUrl = $('#fetch-single-rfq-url').val();
    var saveSalesQuotationUrl = $('#save-supplier_quotation-url').val();
    
    var category_id = $('#category_id').val();  


    var rfq_id = $('#rfq-id').val();
    var supplier_id = $('#supplier-id').val();

    if(rfq_id != null){
        axios.post(fetchSingleRfqUrl,{id: rfq_id} )
            .then(response => {
                setQuoteDetails(response.data);
            })
            .catch(error => {
              // Handle any errors that occurred during the request
              console.error('Error:', error);
            });
    }

    if(supplier_id != null){
        axios.post(fetchSingleSupplierUrl,{id: supplier_id} )
            .then(response => {
                setSupplier(response.data.supplier);
            })
            .catch(error => {
              // Handle any errors that occurred during the request
              console.log('Error:', error);
            });
    }

        // Search Sales Quotation
        $("#search-rfq").autocomplete({
            source: function( request, response ) {
                $.ajax({
                    url: fetchRfqUrl,
                    type: 'post',
                    dataType: "json",
                    data:{
                        _token: token, 
                        search:request.term
                    },
                    beforeSend: function() {
                        $('#rfq-placeholder').html('')
                        $('#search-indicator-rfq').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                    },
                    success: function( data ) {
                        if(data.length > 0){
                            response( data );
                        }
                        else{
                            $('#search-rfq').val('');
                            $('#search-indicator-rfq').html('<small class="text-danger">No Data Found!</small>');
                            return false;
                        }
                    }
                });
            },
            select: function (event, ui) {
                $(event.target).hasClass('is-invalid') ? $(event.target).removeClass('is-invalid') : ''
                $('.validation-errors.rfq_id').remove()
                setQuotation(ui.item);
                $('#search-indicator-rfq').html('');
                return false;
            }
        });
    
        function setQuotation(quotation){  
            axios.post(fetchSingleRfqUrl,{id: quotation.id} )
                .then(response => {
                    setQuoteDetails(response.data);
                })
                .catch(error => {
                  // Handle any errors that occurred during the request
                  console.error('Error:', error);
                });
        }

    function setQuoteDetails(data){
        var empty = '';
        var quotation = data.quotation;
        var html = `<div class="ms-1 align-self-center">
                        <input type="hidden" id="rfq_no" value="${quotation.rfq_no}" />
                        <p class="mb-0 text-muted">RFQ No</p>
                        <h4 class="mt-0 mb-1">${quotation.rfq_no}</h4>
                        <p class="mb-0 text-muted">RFQ Date</p>
                        <h4 class="mt-0 mb-1">${quotation.rfq_date}</h4>
                    </div>`; 
        $('#rfq-placeholder').html(html);
        

        CKEDITOR.instances['client-notes'].setData(quotation.client_notes)
        $('#branch_id').val(quotation.branch_id);
        $('#currency_id').val(quotation.currency_id);
        $('#payment_term_id').val(quotation.payment_term_id);
        if(quotation.rate_option == 1){
            $('#rate-option-1').prop('checked', true);
            $('#rate-option-2').prop('checked', false);
        } else {
            $('#rate-option-1').prop('checked', false);
            $('#rate-option-2').prop('checked', true);
        }
        if(quotation.discount_option == 1){
            $('#discount-option-1').prop('checked', true);
            $('#discount-option-2').prop('checked', false);
        } else {
            $('#discount-option-1').prop('checked', false);
            $('#discount-option-2').prop('checked', true);
        }
   
        $("#search-rfq").val('');
        $('#search-product').focus();

        
        
        console.log(data.units);
        $.each(quotation.items, function(index, item) {
            setQuoteProduct(item,data.units);
        });
    }

     // Add Product into List
     function setQuoteProduct(data,units){
        
        var rowindex;
        if(data){
            var newRow = $("<tr>");
            var cols = `<td> <input hidden name="product_id" value="${data.product.id}" /><span>${data.product.name}</span></td>
                        <td> <input type="text" name="qty" value="${data.qty}" class="form-control qty number_field"> </td>
                        <td>
                            <select name="unit_id" class="form-select unit"></select>
                        </td>
                        <td><input type="text" value="0.00" name="rate" class="form-control number_field rate"><small>Rate : ${data.product.rate}</small> </td>
                        <td><input type="text" value="0.00" name="tax_per" class="form-control number_field tax_per" > </td>
                        <td><input type="text" value="0.00" name="tax_rate" class="form-control number_field tax_rate" readonly> </td>
                        <td> 
                            <input type="text" value="0.00" name="discount" class="form-control number_field discount">
                            <input type="hidden" value="0.00" name="discount_rate" class="form-control number_field discount_rate">
                            <small class="text-primary">Discount Rate : <span class="disc_rate">0.00<span></small>
                        </td>
                        <td> <input type="text" value="0.00" name="sub_total" class="form-control number_field sub_total"> </td>
                        <td class="text-end"><button type="button" class="btn btn-danger remove">-</button></td>`

            newRow.append(cols);
            $("table#product-list tbody").prepend(newRow);

            units.forEach(unit => {
                newRow.find('select').append(`<option value="${unit.id}" ${unit.id == data.unit_id ? `selected` : `` }>${unit.symbol}(${unit.name.toLowerCase()})</option>`)
            });
            $('.number_field').on('input', function() {  this.value = this.value.replace(/[^0-9.]/g, '');});

            $('#search-product').val('');
            rowindex = newRow.index();
            calculateRowProductData(rowindex);
            $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').focus();
        }
        else{
            $('#search-indicator-product').html('<div class="text-danger">Something went wrong! Try again</div>');
        }

        calcGrandTotal()    
    }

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
                    $('#supplier-placeholder').html('')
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
        var html = `<div class="ms-0 align-self-center">
                        <input type="hidden" id="supplier_id" value="${data.id}" />
                        <h4 class="mt-0 mb-1">${data.name}</h4>
                        <p class="mb-0 text-muted"><i class="fas fa-phone"></i>${data.mobile ? data.mobile : empty }</p>
                        <p class="mb-0 text-muted"><i class="far fa-envelope"></i>${data.email_address ? data.email_address : empty }</p><hr>
                        <p class="mb-0 text-muted">${data.address_line_1 ? data.address_line_1 : empty }</p>
                        <p class="mb-0 text-muted">${data.address_line_2 ? data.address_line_2 : empty }</p>
                        <p class="mb-0 text-muted">${data.city ? data.city : empty }, ${ data.state ? data.state : empty }</p>
                        <p class="mb-0 text-muted">PIN : ${ data.pincode ? data.pincode : empty }</p>
                    </div>`;

        data.payment_terms.forEach(term => {
            $('#payment_term_id').append(`<option value="${term.id}">${term.heading}</option>`)
        });          

        $('#supplier-placeholder').html(html);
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
                        <td> <input type="text" value="${data.rate}" name="rate" class="form-control number_field rate"><small class="text-primary">Rate : ${data.rate}</small></td>
                        <td> <input type="text" value="${data.tax_per}" name="tax_per" class="form-control number_field tax_per" > </td>
                        <td> <input type="text" value="0.00" name="tax_rate" class="form-control number_field tax_rate" readonly> </td>
                        <td> 
                            <input type="text" value="0.00" name="discount" class="form-control number_field discount">
                            <input type="hidden" value="0.00" name="discount_rate" class="form-control number_field discount_rate">
                            <small class="text-primary">Discount Rate : <span class="disc_rate">0.00<span></small>
                        </td>
                        <td> <input type="text" value="0.00" name="sub_total" class="form-control number_field sub_total" readonly> </td>
                        <td class="text-end"><button type="button" class="btn btn-danger remove">-</button></td>`

            newRow.append(cols);
            $("table#product-list tbody").prepend(newRow);

            data.units.forEach(unit => {
                newRow.find('select').append(`<option value="${unit.id}">${unit.symbol}(${unit.name.toLowerCase()})</option>`)
            });
            $('.number_field').on('input', function() {  this.value = this.value.replace(/[^0-9.]/g, '');});

            $('#search-product').val('');
            rowindex = newRow.index();
            calculateRowProductData(rowindex);
            $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').focus();
        }
        else{
            $('#search-indicator-product').html('<div class="text-danger">Something went wrong! Try again</div>');
        }
    }

    // Remove Product From List
    $("table#product-list tbody").on("click", ".remove", function(event) {
        rowindex = $(this).closest('tr').index();
        $(this).closest("tr").remove();
        calcGrandTotal();
    });

    //Get value of category on change
    $('#category_id').on('change', (e) => {
        category_id = e.target.value
    });

    // Calculate Row Total
    function calculateRowProductData(rowindex){

        var discount_option = $('.discount_option:checked').val();
        var rate_option = $('.rate_option:checked').val();
        
        var qty = $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val();
        var rate = $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.rate').val();
        var tax_per = $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax_per').val();
        var discount = $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.discount').val();

        // Convert tax_per to a decimal
        tax_per = parseFloat(tax_per) / 100;

        if (rate_option == 1) {
            var tax_less = (parseFloat(qty) * parseFloat(rate)) / (1 + tax_per);
            var tax_rate = Math.ceil((parseFloat(qty) * parseFloat(rate)) - tax_less);
            var original_price = parseFloat(qty) * parseFloat(rate);

            if (discount_option == 1) {
                if (discount > 0) { discount = parseFloat(discount) / 100; }
                var disc_amt = original_price * parseFloat(discount);
                var sub_total = original_price - (original_price * parseFloat(discount));
            } else {
                var disc_amt = parseFloat(discount);
                var sub_total = parseFloat(qty) * parseFloat(rate) - parseFloat(discount);
            }
        } else {
            var tax_rate = rate * parseFloat(qty) * tax_per;
            var original_price = parseFloat(qty) * parseFloat(rate) + parseFloat(tax_rate);

            if (discount_option == 1) {
                if (discount > 0) { discount = parseFloat(discount) / 100; }
                var disc_amt = original_price * parseFloat(discount);
                var sub_total = original_price - (original_price * parseFloat(discount));
            } else {
                var disc_amt = parseFloat(discount);
                var sub_total = parseFloat(qty) * parseFloat(rate) + parseFloat(tax_rate) - parseFloat(discount);
            }
        }

        $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.tax_rate').val(tax_rate.toFixed(2));
        $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.disc_rate').text(disc_amt.toFixed(2));
        $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.discount_rate').val(disc_amt.toFixed(2));
        $('table#product-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.sub_total').val(sub_total.toFixed(2));


        calcGrandTotal();
    }

    // Calculate Grand Total
    function calcGrandTotal(){
        var grandTotal = 0;
        $(".sub_total").each(function() {
           grandTotal += parseFloat($(this).val());
        });

        var overallDiscount = 0;
        $(".discount_rate").each(function() {
            overallDiscount += parseFloat($(this).val());
        });
         
        // $("h4#grand_total").text(grandTotal.toFixed(2));
        $("input#grand_total").val(grandTotal.toFixed(2));
        $("input#overall_discount").val(overallDiscount.toFixed(2));
    }

    // On Qty Change
    $("table#product-list").on('input', '.qty', function() {
        var rowindex = $(this).closest('tr').index();
        calculateRowProductData(rowindex);
    });

    // On Rate Change
    $("table#product-list").on('input', '.rate', function() {
        var rowindex = $(this).closest('tr').index();
        calculateRowProductData(rowindex);
    });

    // On Tax Percentage Change
    $("table#product-list").on('input', '.tax_per', function() {
        var rowindex = $(this).closest('tr').index();
        calculateRowProductData(rowindex);
    });

    // On Discount Change
    $("table#product-list").on('input', '.discount', function() {
        var rowindex = $(this).closest('tr').index();
        calculateRowProductData(rowindex);
    });

    // On Change Rate Option
    $(".rate_option").click(function(){
        $('#product-list > tbody  > tr').each(function(rowindex, tr) { 
            calculateRowProductData(rowindex);
        });
     });
      
     // On Change Discount Option
     $(".discount_option").click(function(){
        $('#product-list > tbody  > tr').each(function(rowindex, tr) { 
            calculateRowProductData(rowindex);
        });
     });

    // Save Quotation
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

            const unit = row.querySelector('.unit')
            const name = unit.name;
            const value = unit.value;
            formData[i][name] = value
        });

        // Convert the formData object to a JSON string
        const jsonString = JSON.stringify(formData);

        
        let payload = {
            '_token': token,
            'supplier_quotation' : { 
                'quotation_date': $('#quotation_date').val(),
                'quotation_no': $('#quotation_no').val(),
                'rfq_id': $('#rfq-id').val(),
                'discount_option' : $('.discount_option:checked').val(),
                'rate_option' : $('.rate_option:checked').val(),
                'valid_upto' : $('#valid_upto').val(),
                'supplier_id': $('#supplier_id').val(),
                'branch_id': $('#branch_id').val(),
                'currency_id': $('#currency_id').val(),
                'payment_term_id': $('#payment_term_id').val(),
                'grand_total': $('input#grand_total').val(),
                'overall_discount': $('input#overall_discount').val(),
                'client_notes' : CKEDITOR.instances['client-notes'].getData()
            },
            'details': JSON.parse(jsonString)
        }

        return payload;
    }

    const submitForm = () => {
        const payload = getFormData();
        axios.post(saveSalesQuotationUrl, payload)
                .then(response => {
                    toastr.success('Sucessfully created the quotation.');
                    window.location.replace('/purchase/supplier_quotation/'+response.data.id);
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
                            if (key === 'supplier_quotation.supplier_id') {
                                // Customer error
                                $('#search-supplier').addClass('is-invalid');
                                $('#supplier-error').text(value[0]); 
                            } else if (key === 'details') {
                                // Product error
                                $('#product-error').text(value[0]); // Display the product error
                            } else if (key === 'supplier_quotation.quotation_no') {
                                // Quotation number error
                                $('#quotation_no').addClass('is-invalid');
                                $('#quotation-no-error').text(value[0]); // Display the quotation number error
                            } else if (key === 'supplier_quotation.branch_id') {
                                // Branch error
                                $('#branch_id').addClass('is-invalid');
                                $('#branch-error').text(value[0]); // Display the branch error
                            }
                            else if (key === 'supplier_quotation.currency_id') {
                                // Branch error
                                $('#currency_id').addClass('is-invalid');
                                $('#currency-error').text(value[0]); // Display the branch error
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
                    window.location.replace('/purchase/supplier_quotation/'+response.data.id);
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
                            if (key === 'supplier_quotation.supplier_id') {
                                // Customer error
                                $('#search-supplier').addClass('is-invalid');
                                $('#supplier-error').text(value[0]); 
                            } else if (key === 'details') {
                                // Product error
                                $('#product-error').text(value[0]); // Display the product error
                            } else if (key === 'supplier_quotation.quotation_no') {
                                // Quotation number error
                                $('#quotation_no').addClass('is-invalid');
                                $('#quotation-no-error').text(value[0]); // Display the quotation number error
                            } else if (key === 'supplier_quotation.branch_id') {
                                // Branch error
                                $('#branch_id').addClass('is-invalid');
                                $('#branch-error').text(value[0]); // Display the branch error
                            }
                            else if (key === 'supplier_quotation.currency_id') {
                                // Branch error
                                $('#currency_id').addClass('is-invalid');
                                $('#currency-error').text(value[0]); // Display the branch error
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