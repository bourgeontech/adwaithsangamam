$(function() {
    
    // Search Product
    var fetchPoojaUrl = $('#fetch-pooja-url').val();
    var fetchDevoteeUrl = $('#fetch-devotee-url').val();
    var saveDevoteeUrl = $('#save-devotee-url').val();
    var token = $('meta[name="csrf-token"]').attr('content');
    var rowcount = 1; 
    toastr.options =  { "closeButton" : true,  "progressBar" : true  }

    $("#search-devotee").autocomplete({
        source: function( request, response ) {
            $.ajax({
                url:fetchDevoteeUrl,
                type: 'post',
                dataType: "json",
                data:{
                    _token: token, 
                    search:request.term
                },
                beforeSend: function() {
                    $('#devotee-placeholder').html('')
                    $('#search-indicator-devotee').html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                },
                success: function( data ) {
                    if(data.length > 0){
                        response( data );
                    }
                    else{
                        $('#search-devotee').val('');
                        $('#search-indicator-devotee').html('<small class="text-danger">No Data Found!</small>');
                        return false;
                    }
                }
            });
        },
        select: function (event, ui) {
            setDevotee(ui.item);
            $('#search-indicator-devotee').html('');
            return false;
        }
    });

    function setDevotee(data){
        var empty = '';
        var html = '<div class="ms-3 align-self-center">';
        html += '<input type="hidden" id="devotee_id" value="'+data.id+'" />';
        html += '<h5 class="mt-0 mb-1">'+data.name+'</h5>'; 
        html += '<p class="mb-0 text-muted"><i class="fas fa-phone"></i> '+data.mobile+'</p>';
        html += '<p class="mb-0 text-muted"><i class="far fa-envelope"></i> '+ ( data.email ? data.email : empty ) +'</p><hr>';
        html += '<p class="mb-0 text-muted">'+ ( data.address_line_1 ? data.address_line_1 : empty ) +'</p>';
        html += '<p class="mb-0 text-muted">'+ ( data.address_line_2 ? data.address_line_2 : empty ) +'</p>';
        html += '<p class="mb-0 text-muted">'+ ( data.city ? data.city : empty ) +', '+ ( data.state ? data.state : empty ) +'</p>';
        html += '<p class="mb-0 text-muted">PIN : '+ ( data.pincode ? data.pincode : empty ) +'</p>';
        html += '</div>';
        $('#devotee-placeholder').html(html);
        $("#search-devotee").val('');
        $('#search-pooja').focus();
    }

    $( "#add-devotee-model" ).submit(function( event ) {
        event.preventDefault();
        var payload = {
            name : $('#devotee-name').val(),
            mobile : $('#devotee-mobile').val(),
            email : $('#devotee-email').val(),
            address_line_1 : $('#devotee-address-line-1').val(),
            address_line_2 : $('#devotee-address-line-2').val(),
            city : $('#devotee-city').val(),
            state : $('#devotee-state').val(),
            pincode : $('#devotee-pincode').val(),
            _token: token, 
        }
        $('#search-indicator-devotee').html('<small class="text-danger">No Data Found!</small>');
        $.ajax({
            url: saveDevoteeUrl,
            data: payload,
            type: "POST",
            beforeSend : function(){
                $('#save-indicator').html('<div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div><small class="ml-2 text-primary">Saving...Please Wait!</small>');
            },
        }).done(function(res) {
            toastr.options =
            {
            "closeButton" : true,
            "progressBar" : true
            }
            toastr.success("Saved!");
            console.log(res);
            setDevotee(res);
            $('#save-indicator').html('');
            setTimeout(() => {
                $('#devotee-name').val('');
                $('#devotee-mobile').val('');
                $('#devotee-email').val('');
                $('#devotee-address-line-1').val('');
                $('#devotee-address-line-2').val('');
                $('#devotee-city').val('');
                $('#devotee-state').val('');
                $('#devotee-pincode').val('');
                $('#exampleModalSmall').modal('toggle');
            }, 1000);
        }).fail(function(err) {
            $('#save-indicator').html('');
            for (var [ el, message ] of Object.entries(err.responseJSON.errors)) {
                $('#devotee-' + el).addClass('is-invalid');
                $('#devotee-' + el +'-msg').text(message);
            }
        });
      });


    $('.deity_id').on('change', (e) => {
        let elm = e.target;
        let row = $(elm).closest('tr')
        let deity_id = e.target.value
        $(row).find('[name="deity_id"]').val(deity_id)
    })


    // Search Pooja
    $(document).on('keyup', '.search-pooja', function(e) {
        $(this).autocomplete({
        
            source: function( request, response ) {
                let elm = $(this)[0].element;
                let row = $(elm).closest('tr')
                let deity_id = $(row).find('.deity_id').val()
    
                let searchIndicator = elm.next()
                $.ajax({
                    url:fetchPoojaUrl,
                    type: 'post',
                    dataType: "json",
                    data:{
                        _token: token, 
                        deity_id:deity_id,
                        keyword:request.term
                    },
                    beforeSend: function() {
                        searchIndicator.html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                    },
                    success: function( data ) {
                        if(data.length > 0){
                            response( data );
                        }
                        else{
                            elm.val('');
                            searchIndicator.html('<small class="text-danger">No Data Found!</small>');
                            return false;
                        }
                    }
                });
            },
            select: function (event, ui) {
                let readonlyornot = (ui.item.deity_id == 0 ? false : true);
    
                let row = event.target.closest('tr')
                let rowIndex = $(row).index()
                $(row).find('[name="deity_id"]').val(ui.item.deity_id)
                $(row).find('.deity_pooja_id').val(ui.item.deity_pooja_id)
                $(row).find('.rate').val(ui.item.deity_pooja_rate)
                $(row).find('.amt').prop('readonly', readonlyornot)
                $(row).find('.pooja_id').val(ui.item.pooja_id)
                $(row).find('.time')[0].options.forEach(element => {
                    element.value == ui.item.time ? $(element).prop('selected', true) : ''
                })
                
                calculateRowProductData(rowIndex);

                $(row).find('.search-indicator-pooja').html('');
                
                return false;
            }
        });
    })
    

    // Search Star
    $(document).on('keyup', '.search-star', function(e) {
        $(this).autocomplete({
            source: function( request, response ) {
                $.ajax({
                    url: '/stars/fetch',
                    type: 'post',
                    dataType: "json",
                    data:{
                        _token: token, 
                        keyword:request.term
                    },
                    beforeSend: function() {
                        $(e.target).next().html('<small class="text-primary">Loading...Please Wait!</small><div class="spinner-border spinner-border-sm text-primary ms-auto" role="status" aria-hidden="true"></div>');
                    },
                    success: function( data ) {
                        if(data.length > 0){
                            response( data );
                        }
                        else{
                            $(e.target).val('');
                            $(e.target).next().html('<small class="text-danger">No Data Found!</small>');
                            return false;
                        }
                    }
                });
            },
            select: function (event, ui) {
                event.target.previousSibling.value = ui.item.id
                $(e.target).next().html('');
                return false;
            }
        });
    })

    // Get Deities
    const getDeities = (row) => {
        $.ajax({
            url: '/deities/fetch',
            type: 'get',
            dataType: 'json',
            success: function(data) {
                $(row).find('select.deity_id').append('<option value="">Select Deity</option>')
                data.forEach(deity => {
                    $(row).find('select.deity_id').append('<option value="'+deity.id+'">'+deity.name+'</option>')
                });
            }
        });
    }

    // 
    function setProduct(){
        var rowindex;
        var newRow = $("<tr>");
            var cols = '';
            cols += ''+
            '<th>' + 
            '   <select class="form-select deity_id" name="deity_id">' + 
            '   </select>' + 
            '</th>' + 
            '<td><input type="text" name="name" class="form-control name" placeholder="Enter name"></td>' + 
            '<td>' + 
            '   <input type="hidden" class="star_id" name="star_id" value="1" /><input type="text" class="search-star form-control" placeholder="Search star by name / code">' + 
            '   <div class="d-flex align-items-center"  class="search-indicator-star"></div>' + 
            '</td>' + 
            '<th>' + 
            '   <input type="hidden"class="pooja_id" name="pooja_id" value=""/>' + 
            '   <input type="hidden" name="deity_pooja_id" class="deity_pooja_id" value=""/>' + 
            '   <input type="text" class="form-control search-pooja" placeholder="Search pooja by name / code">' + 
            '   <div class="d-flex align-items-center search-indicator-pooja"  id="search-indicator-pooja"></div>' + 
            '</th>' + 
            '<td><input type="text" name="qty" class="form-control qty number_field" size="3" value="1"></td>' + 
            '<td><input type="text" name="rate" class="form-control rate" size="4" value="0.00" readonly></td>' + 
            '<td><input type="text" name="amount" class="form-control amt" size="4" value="0.00"></td>' + 
            '<td><input type="date" name="pooja_date" class="form-control pooja_date" size="5" value=""></td>' + 
            '<td>' + 
            '   <select name="time" class="form-select time">' + 
            '      <option value="A">All</option>' + 
            '      <option value="M">M</option>' + 
            '      <option value="E">E</option>' + 
            '      <option value="N">N</option>' + 
            '   </select>' + 
            '</td>' + 
            '<td class="text-end"><button type="button" class="btn btn-danger remove">-</button></td>' + 
            '' + 
            '';
            newRow.append(cols);
            $("table#pooja-list tbody").prepend(newRow);

            getDeities(newRow)

            $('.number_field').on('input', function() {  this.value = this.value.replace(/[^0-9]/g, '');});
            
            rowindex = newRow.index();
            $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.deity_id').focus();
            calculateRowProductData(rowindex); 
    }


    function calculateRowProductData(rowindex){
        var pooja_date = $('#bill_date').val();
        var qty = $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').val();
        var rate = $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.rate').val();
        var amt = parseFloat(qty) * parseFloat(rate);
        
        $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.amt').val(amt.toFixed(2));
        $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.pooja_date').val(pooja_date);
        calcGrandTotal();
        
    }

    function calcGrandTotal(){
        var grandTotal = 0;
        $(".amt").each(function() {
           grandTotal += parseFloat($(this).val());
        });
        $("h4#grand_total").text(grandTotal.toFixed(2));
        $("input#grand_total").val(grandTotal.toFixed(2));
        var receivedAmount = $('#received_amount').val()
        $('h4#balance_amount').text((grandTotal-receivedAmount).toFixed(2))
        $('input#balance_amount').val((grandTotal-receivedAmount).toFixed(2))

        receivedAmount < grandTotal ? $('#credit').prop('checked', true) : $('#cash').prop('checked', true)
        $('#balance_amount').val() == 0 ? $('#cash').prop('checked', true) : ''
    }

    
    $("table#pooja-list").on('input', '.qty', function() {
        var rowindex = $(this).closest('tr').index();
        calculateRowProductData(rowindex);
    });

    // Remove row
    $("table#pooja-list tbody").on("click", ".remove", function(event) {
        rowindex = $(this).closest('tr').index();
        $(this).closest("tr").remove();
        calcGrandTotal();
    });

    //  Calculate Balance
    $('#received_amount').on('keyup', () => {
        let grandTotal = $('input#grand_total').val()
        let receivedAmount = $('#received_amount').val()
        let balanceAmount = parseFloat(grandTotal-receivedAmount)
        balanceAmount = +balanceAmount;
        let balance = (balanceAmount > 0) ? balanceAmount : 0 - balanceAmount;
        grandTotal > 0 ?
            ($('input#balance_amount').val(balance),
            $('h4#balance_amount').text((balance.toFixed(2)))) : ''
    
        receivedAmount < grandTotal ? $('#credit').prop('checked', true) : $('#cash').prop('checked', true)
        balanceAmount < 0 ? $('#balance_label').text('Change') : $('#balance_label').text('Balance to be Paid')
        balanceAmount == 0 ? $('#cash').prop('checked', true) : ''
    })

    // Translate Text 
    $(document).on('keyup', '.name', function() {
        var translate_url = "/translate-text";
        $(this).autocomplete({
            source: function(request, response) {
                console.log(request.term)
                $.ajax({
                    url: translate_url,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        word: request.term
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            minLength: 2
        });
    });


    // Save Bill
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
                    (select.value.length > 0 ?
                        formData[i][name] = value : '') : '';
            });
            
        });

        // Convert the formData object to a JSON string
        const jsonString = JSON.stringify(formData);

        console.log(formData);

        let payload = {
            '_token': token,
            'bill_date': $('#bill_date').val(),
            'payment_mode': $('#payment_mode').val(),
            'total': $('input#grand_total').val(),
            'received': $('#received_amount').val(),
            'devotee_id': $('#devotee_id').val(),
            'data': JSON.parse(jsonString)
        }

        return payload;
    }

    const submitAndPrintForm = () => {

        $.ajax({
            url: '/billing/store',
            type: 'post',
            dataType: 'json',
            data: getFormData(),
            success: function(data, status, xhr) {
                if(xhr.status == 200 ) {
                    toastr.success('Sucessfully created the bill.')
                    window.open('/billing/'+data.id+'/print', '_blank').focus();

                    $('input#grand_total').val(0)
                    $('h5#grand_total').text(0.00)
                    $('#received_amount').val(0),
                    $('h4#balance_amount').text(0.00),
                    $('input#balance_amount').val(0),
                    $('tbody').empty()
                    setProduct()
                } 
            },
            error: function (xhr) {
                $('.validation-errors').html('');
                $.each(xhr.responseJSON.errors, function(key,value) {
                    let match = key.match(/data\.(\d+)\.(.*)/);
                    if (match) {
                        let index = match[1];
                        let name = match[2];
                        let actualFieldName = `data[${index}][${name}]`;
                        let row = $('tbody tr').eq(index)
                        let input = ( name == 'star_id' ? row[0].querySelector('.search-star') : row[0].querySelector(`[name="${name}"]`) )
                        $(input).addClass('is-invalid')
                        $(input).parent().append('<span class="validation-errors error">'+value+'</span>');
                    
                    } else {
                        $(`[name="${key}"]`).addClass('is-invalid')
                        key == 'data' ? toastr.warning(value) : ''
                    }

                }); 
             },
        });
    }

    const submitForm = () => {
        console.log($('[name="star_id"]'),getFormData());
        $.ajax({
            url: '/billing/store',
            type: 'post',
            dataType: 'json',
            data: getFormData(),
            success: function(data, status, xhr) {
                if(xhr.status == 200 ) {
                    toastr.success('Sucessfully created the bill.')
                    $('input#grand_total').val(0)
                    $('h5#grand_total').text(0.00)
                    $('#received_amount').val(0),
                    $('h4#balance_amount').text(0.00),
                    $('input#balance_amount').val(0),
                    $('tbody').empty()
                    setProduct()
                } 
            },
            error: function (xhr) {
                $('.validation-errors').html('');
                $.each(xhr.responseJSON.errors, function(key,value) {
                    let match = key.match(/data\.(\d+)\.(.*)/);
                    if (match) {
                        let index = match[1];
                        let name = match[2];
                        let actualFieldName = `data[${index}][${name}]`;
                        let row = $('tbody tr').eq(index)
                        let input = ( name == 'star_id' ? row[0].querySelector('.search-star') : ( name == 'deity_pooja_id' ? row[0].querySelector('.search-pooja') : row[0].querySelector(`[name="${name}"]`) ) )
                        $(input).addClass('is-invalid')
                        $(input).parent().append('<span class="validation-errors error">'+value+'</span>');
                    
                    } else {
                        $(`[name="${key}"]`).addClass('is-invalid')
                        key == 'data' ? toastr.warning(value) : ''
                    }

                }); 
             },
        });
    }

    $('#saveBillBtn').on('click', () => {
        submitForm()
    })

    $('#save_and_print').on('click', () => {
        submitAndPrintForm()
    })

    $('#add-row-btn').on('click', () => {
        setProduct()
    })

    // Key control
    document.addEventListener("keydown", function(e) {
        if( e.keyCode == 107 || e.keyCode == 45 ) {
             e.preventDefault();
             $('#poojal-list .deity_id').focus();
        }
        if( e.keyCode == 13) {
            e.preventDefault();
            if($('#pooja-list .deity_id').is(':focus') == true){
                var rowindex = $("#pooja-list .deity_id").closest('tr').index();
                // console.log($('#pooja-list .deity_id').val().length);
                if($('#pooja-list .deity_id').val().length > 0){
                    $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.name').focus().select();
                }
                else{
                    toastr.warning("Please select a deity!");
                }
            }
            else if($('#pooja-list .name').is(':focus') == true){
                var rowindex = $("#pooja-list .name").closest('tr').index();
                if($('#pooja-list .name').val().length > 0){
                    var translate_url = "/translate-text";
                    var elm = $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.name')[0];
                    elm.value = elm.value.replace(/[^A-Za-z.]/g, '')

                    $.ajax({
                        url: translate_url,
                        type: 'post',
                        dataType: 'json',
                        data: {
                            word: elm.value
                        },
                        success: function(data) {
                            $(elm).val(data.name);
                        }
                    });

                    $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.search-star').focus().select();
                }
                else{
                    toastr.warning("Please enter name!");
                }
            }
            else if($('#pooja-list .search-star').is(':focus') == true){
                var rowindex = $("#pooja-list .search-star").closest('tr').index();
                if($('#pooja-list .search-star').val().length > 0){
                    $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.search-pooja').focus();
                }
                else{
                    toastr.warning("Please select star!");
                }
            }
            else if($('#pooja-list .search-pooja').is(':focus') == true){
                var rowindex = $("#pooja-list .search-pooja").closest('tr').index();
                if($('#pooja-list .search-pooja').val().length > 0){
                    $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.qty').focus();
                }
                else{
                    toastr.warning("Please select star!");
                }
            }
            else if($('#pooja-list .qty').is(':focus') == true){
                var rowindex = $("#pooja-list .qty").closest('tr').index();
                if(isNaN($('#pooja-list .qty').val())){
                    $('#pooja-list .qty').val(1);
                    calculateRowProductData(rowindex);
                    toastr.warning("Non numeric characters are not allowed!");
                }
                else if($('#pooja-list .qty').val() < 1){
                    $('#pooja-list .qty').val(1);
                    calculateRowProductData(rowindex);
                    toastr.warning("Minimum quantity is 1!");
                }
                else{
                    var deity_id = $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.deity_id').val();  
                    if(deity_id == 0){
                        $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.amt').focus();   
                    }
                    else{ 
                        $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.pooja_date').focus(); 
                    }     
                }
            }
            else if($('#pooja-list .amt').is(':focus') == true){
                var rowindex = $("#pooja-list .amt").closest('tr').index();
                if(isNaN($('#pooja-list .amt').val())){
                    $('#pooja-list .amt').val(' ');
                    calculateRowProductData(rowindex);
                    toastr.warning("Non numeric characters are not allowed!");
                }
                else if($('#pooja-list .amt').val() < 1){
                    $('#pooja-list .amt').val(1);
                    calculateRowProductData(rowindex);
                    toastr.warning("Minimum amount is 1!");
                }
                else{
                    $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.pooja_date').focus(); 
                }
            }
            else if($('#pooja-list .pooja_date').is(':focus') == true){
                var rowindex = $("#pooja-list .pooja_date").closest('tr').index();
                var pooja_date = $('#bill_date').val();
                if($('#pooja-list .pooja_date').val() < pooja_date){
                    $("#pooja-list .pooja_date").val(pooja_date);
                    toastr.warning("Previous date is not allowed!");
                }
                else{
                    $('table#pooja-list tbody tr:nth-child(' + (rowindex + 1) + ')').find('.time').focus().select();
                }
            } 
            else if($('#pooja-list .time').is(':focus') == true){
                var rowindex = $("#pooja-list .time").closest('tr').index();
                setProduct()
                // $('#search-pooja').focus().select();
            } 
            else if($('#payment_mode').is(':focus') == true){
                $('#save_and_print').focus();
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
        if( e.keyCode == 112 ) {
            submitForm();
            console.log('F1');
        }
        if( e.keyCode == 113 ) {
            submitAndPrintForm();
            console.log('F2');
        }
    }, false); 
    
    // 
    $(document).ready(() => {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('.deity_id').focus();
        
        let restart = sessionStorage.getItem("restart")

        restart ? ( sessionStorage.clear(), toastr.success('Successfully created an entry!')) : ''
        

        $('#received_amount').val() < $('#grand_total').val() ? $('#credit').prop('checked', true) : $('#cash').prop('checked', true)
        $('#balance_amount').val() == 0 ? $('#cash').prop('checked', true) : ''
    });
});