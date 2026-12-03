 
$(function () {

    var token = $('meta[name="csrf-token"]').attr('content');
    var importPricelistUrl = $('#import-pricelist-url').val();
    var fetchSupplierUrl = $('#fetch-supplier-url').val();
    var fetchProductUrl = $('#fetch-product-url').val();

        // Search Customer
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
            var html = `<div class="ms-3 align-self-center">
                            <input type="hidden" id="supplier_id" value="${data.id}" />
                            <h4 class="mt-0 mb-1">${data.name}</h4>
                            <p class="mb-0 text-muted"><i class="fas fa-phone"></i>${data.mobile ? data.mobile : empty }</p>
                            <p class="mb-0 text-muted"><i class="far fa-envelope"></i>${data.email_address ? data.email_address : empty }</p><hr>
                            <p class="mb-0 text-muted">${data.address_line_1 ? data.address_line_1 : empty }</p>
                            <p class="mb-0 text-muted">${data.address_line_2 ? data.address_line_2 : empty }</p>
                            <p class="mb-0 text-muted">${data.city ? data.city : empty }, ${ data.state ? data.state : empty }</p>
                            <p class="mb-0 text-muted">PIN : ${ data.pincode ? data.pincode : empty }</p>
                        </div>`;
    
               
    
            $('#supplier-placeholder').html(html);
            $("#search-supplier").val('');
            $('#search-product').focus();
        }

    // Search Product
    var category_id = $('#category_id').val();  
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
                        <td> <input type="text" name="product_code" value="" class="form-control product_code"> </td>
                        <td> <input type="text" name="brand" value="" class="form-control brand"> </td>
                        <td>
                            <select name="unit_id" class="form-select unit"></select>
                        </td>
                        <td> <input type="text" value="0.00" name="package_size" class="form-control number_field package_size" readonly> </td>
                        <td> <input type="text" value="0.00" name="rate" class="form-control number_field rate" readonly> </td>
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
        var supplier_id = $('#supplier_id').val();
        var valid_from = $('#valid-from').val();
        var valid_to = $('#valid-to').val();
        if (selectedFile) {
            // Create a FormData object and append the file to it
            const formData = new FormData();
            formData.append('file', selectedFile);
            formData.append('supplier_id', supplier_id);
            formData.append('valid_from', valid_from);
            formData.append('valid_to', valid_to);

            // Show the upload indicator
            uploadIndicator.style.display = 'block';

            // Make a POST request using Axios
            axios.post(importPricelistUrl, formData, {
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
                window.location.replace('/purchase/supplier-product/create');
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