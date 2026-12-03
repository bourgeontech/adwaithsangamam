$(function() {
    
    // Search Product
    var fetchPoojaUrl = $('#fetch-pooja-url').val();
    var fetchDevoteeUrl = $('#fetch-devotee-url').val();
    var saveDevoteeUrl = $('#save-devotee-url').val();
    var scheduleType = $('.schedule_type').val()
    var startDate = $('#start_date').val()
    var endDate = ''
    var poojaDetails = []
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
        localStorage.setItem('devotee', JSON.stringify(data))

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
        $('#schedule_type').focus();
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
                let deity_id = $('#deity_id').val()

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
                let readonlyornot = (ui.item.deity_id == 0 ? false : true)

                $('#pooja_id').val(ui.item.pooja_id)
                $('#deity_pooja_id').val(ui.item.deity_pooja_id)
                $('#rate').val(ui.item.deity_pooja_rate)
                $('.amt').prop('readonly', readonlyornot)
                $('#time')[0].options.forEach(element => {
                    element.value == ui.item.time ? $(element).prop('selected', true) : ''
                })
                // calculateRowProductData(rowIndex);
                $('.search-indicator-pooja').html('');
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
                $(event.target).prev().val(ui.item.id)
                $(event.target).next().html('');
                return false;
            }
        });
    })

    // Other Star
    $(document).on('keyup', '#other_options', function(e) {
        $(this).autocomplete({
            source: function( request, response ) {
                $.ajax({
                    url: '/stars/other/fetch',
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
                $('#special_star_id').val(ui.item.id)
                $(event.target).next().html('');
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
            // '   <input type="hidden" name="deity_id" value=""/>' + 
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
         $("#grand_total").val(grandTotal.toFixed(2));
         var receivedAmount = $('#received_amount').val()
         $('#balance_amount').val((grandTotal-receivedAmount).toFixed(2))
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
        let grandTotal = $('#grand_total').val()
        let receivedAmount = $('#received_amount').val()
        
        grandTotal > 0 ?
            $('#balance_amount').val(parseFloat(grandTotal-receivedAmount)) : ''
    })

    // Translate Text 
    $(document).on('input', '.name', function(e) {
        // var translate_url = "/translate-text";
        // var elm = e.target;
        // elm.value = elm.value.replace(/[^A-Za-z]/g, '')
        
        // $(this).autocomplete({
        //     source: function(request, response) {
        //         request.term = request.term.replace(/[^A-Za-z]/g, '')
        //         $.ajax({
        //             url: translate_url,
        //             type: 'post',
        //             dataType: 'json',
        //             data: {
        //                 word: request.term
        //             },
        //             success: function(data) {
        //                 // response(data)
        //                 console.log($(elm), data.name);
        //                 $(elm).val(data.name);
        //             }
        //         });
        //     },
        //     minLength: 2
        // });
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
            // const time = row.querySelector('.time')
            // const name = time.name;
            // const value = time.value;
            // formData[i][name] = value

            
            
        });

        // Convert the formData object to a JSON string
        const jsonString = JSON.stringify(formData);


        let payload = {
            '_token': token,
            'bill_date': $('#bill_date').val(),
            'payment_mode': $('#payment_mode').val(),
            'total': $('#grand_total').val(),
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

                    $('#grand_total').val(0)
                    $('#received_amount').val(0),
                    $('#balance_amount').val(0),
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

        $.ajax({
            url: '/billing/store',
            type: 'post',
            dataType: 'json',
            data: getFormData(),
            success: function(data, status, xhr) {
                if(xhr.status == 200 ) {
                    toastr.success('Sucessfully created the bill.')
                    $('#grand_total').val(0),
                    $('#received_amount').val(0),
                    $('#balance_amount').val(0),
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

    const cleardata = () => {
        $('#schedule_type').val('daily').select()
        $('#start_date').val(new Date().toISOString().substring(0, 10))
        $('#no_of_days').val(2)
        $('#no_of_weeks').val(1)
        $('#no_of_months').val(1)
        $('#prasadam').val(0).select()
        $('#deity_id').val(1).select()
        $('#pooja_id').val('')
        $('#deity_pooja_id').val('')
        $('#search-pooja').val('')
        $('#name').val('')
        $('#star').val('')
        $('#search-star').val('')
        $('#other_options').val('')
        $('#special_star_id').val('')
        $('#qty').val(1)
        $('#rate').val(0.00)
        $('#time').val('M').select()
        
        
        setEndDate(new Date($('#start_date').val()), $('#schedule_type').val(), $('#no_of_days').val())
    }

    const savePoojaDetails = () => {

        let details = {
            'deity_id': $('#deity_id').val(),
            'deity_name': $('#deity_id').find("option[value='" + $('#deity_id').val() + "']").text(),
            'pooja_id': $('#pooja_id').val(),
            'pooja_name': $('#search-pooja').val(),
            'name': $('#name').val(),
            'star_id': $('#star_id').val(),
            'star_name': $('#search-star').val(),
            'qty': $('#qty').val(),
            'rate': $('#rate').val(),
            'is_scheduled': 1,
            'schedule_type': scheduleType,
            'start_date': $('#start_date').val(),
            'end_date': $('#end_date').val(),
            'no_of_days': scheduleType == 'daily' ? $('#no_of_days').val() : null,
            'no_of_weeks': scheduleType == 'weekly' ? $('#no_of_weeks').val() : null,
            'no_of_months': scheduleType == 'monthly' ? $('#no_of_months').val() : (scheduleType == 'other' ? $('#no_of_months').val() : null),
            'weekday': scheduleType == 'weekly' ? $('#weekday').val() : null,
            'weekday_name': scheduleType == 'weekly' ? $('#weekday').find("option[value='" + $('#weekday').val() + "']").text() : null,
            'month_star': scheduleType == 'monthly' ? $('#month_star').val() : null,
            'month_star_name': scheduleType == 'monthly' ? $('#star').val() : null,
            'special_star_id': scheduleType == 'other' ? $('#special_star_id').val() : null,
            'other_options': scheduleType == 'other' ? $('#other_options').val() : null,
            'time': $('#time').val(),
        }

        poojaDetails.push(details);
        
        cleardata();

        if (localStorage.getItem("current_details")) {
            // localStorage.removeItem('current_details')
            localStorage.setItem('current_details', JSON.stringify(details))
        } else {
            localStorage.setItem('current_details', JSON.stringify(details))
        }

        localStorage.setItem('pooja_details', JSON.stringify(poojaDetails))
        $('#discardBtn').removeClass('d-none')
    }

    const showData = () => {
        $('table#pooja-details tbody').empty()
        let details = localStorage.getItem('pooja_details')
        details = JSON.parse(details)
        details ? details.forEach(data => {
            let tr = $('<tr>');
            let cols = ''
            cols += '<td>'+data.deity_name+'</td>'
            cols += '<td>'+data.pooja_name+'</td>'
            cols += '<td>'+data.name+'</td>'
            cols += '<td>'+data.star_name+'</td>'
            cols += '<td>'+data.qty+'</td>'
            cols += '<td>'+data.rate+'</td>'
            // cols += '<td>'+data.time+'</td>'
            cols += '<td>'+data.schedule_type+'</td>'
            cols += '<td>'+data.start_date+'</td>'
            let count = (data.schedule_type == 'daily' ? data.no_of_days : (data.schedule_type == 'weekly' ? data.no_of_weeks : data.no_of_months))
            cols += '<td>'+count+'</td>'
            cols += '<td>'+(data.schedule_type == 'weekly' ? data.weekday_name : (data.schedule_type == 'monthly' ? data.month_star_name : (data.schedule_type == 'other' ? data.other_options : '')))+'</td>'
            tr.append(cols)
            
            $('table#pooja-details tbody').append(tr)
        }) : '';
    }

    const checkData = () => {
        !$('#deity_id').val() ? toastr.warning('Please select a Deity') : ''
        !$('#pooja_id').val() ? toastr.warning('Please select a Pooja') : ''
        !$('#name').val() ? toastr.warning('Please input a name') : ''
        !$('#star_id').val() ? toastr.warning('Please select a Star') : ''
        !$('#qty').val() ? toastr.warning('Please input a quantity') : ''
        $('#rate').val() ? toastr.warning('Please input a rate') : ''
        
        // scheduleType == 'daily' ? $('#no_of_days').val() : null
        // scheduleType == 'weekly' ? $('#no_of_weeks').val() : null
        // scheduleType == 'monthly' ? $('#no_of_months').val() : (scheduleType == 'other' ? $('#no_of_months').val() : null)
        // scheduleType == 'weekly' ? $('#weekday').val() : null
        // scheduleType == 'weekly' ? $('#weekday').find("option[value='" + $('#weekday').val() + "']").text() : null
        // scheduleType == 'monthly' ? $('#month_star').val() : null
        // scheduleType == 'monthly' ? $('#star').val() : null
        // scheduleType == 'other' ? $('#special_star_id').val() : null
        // scheduleType == 'other' ? $('#other_options').val() : null
        // $('#time').val()
    }


    const previewDetails = () => {
        let details = localStorage.getItem('pooja_details')
        
        details ?
            $.ajax({
                url: '/billing/schedule/details',
                type: 'post',
                dataType: 'json',
                data: {
                    'details': details
                },
                success: function(data) {
                    localStorage.setItem('preview_details', JSON.stringify(data))
                    window.location.href = '/billing/schedule/preview'
                }
            }) : checkData();
    }
    // Key control
    document.addEventListener("keydown", function(e) {
        if( e.keyCode == 107 || e.keyCode == 45 ) {
             e.preventDefault();
             $('#poojal-list #schedule_type').focus();
        }
        if( e.keyCode == 13) {
            e.preventDefault();

            if($('#pooja-list #schedule_type').is(':focus') == true){
                if($('#pooja-list #schedule_type').val().length > 0){
                    if(scheduleType == 'daily') {
                        $('#start_date').focus();
                    } else if (scheduleType == 'weekly') {
                        $('#weekday').focus();
                    } else if (scheduleType == 'monthly') {
                        $('#star').focus();
                    } else if (scheduleType == 'other') {
                        $('#other_options').focus();
                    }
                }
                else{
                    toastr.warning("Please select one of the D/W/M/O!");
                }
            }
            else if($('#pooja-list #start_date').is(':focus') == true){
                if($('#pooja-list #start_date').val().length > 0){
                    if(scheduleType == 'daily') {
                        $('#no_of_days').focus();
                    } else if (scheduleType == 'weekly') {
                        $('#no_of_weeks').focus();
                    } else if (scheduleType == 'monthly') {
                        $('#no_of_months').focus();
                    } else if (scheduleType == 'other') {
                        $('#no_of_months').focus();
                    }
                }
                else{
                    toastr.warning("Please select a date");
                }
            }
            else if($('#pooja-list #weekday').is(':focus') == true){
                if($('#pooja-list #weekday').val().length > 0){
                    $('#start_date').focus();
                }
                else{
                    toastr.warning("Please select a weekday");
                }
            }
            else if($('#pooja-list #star').is(':focus') == true){
                if($('#pooja-list #star').val().length > 0){
                    $('#start_date').focus();
                }
                else{
                    toastr.warning("Please input a star");
                }
            }
            else if($('#pooja-list #other_options').is(':focus') == true){
                if($('#pooja-list #other_options').val().length > 0){
                    $('#start_date').focus();
                }
                else{
                    toastr.warning("Please input other options");
                }
            }
            else if($('#pooja-list #no_of_days').is(':focus') == true){
                if($('#pooja-list #no_of_days').val().length > 0){
                    $('#prasadam').focus();
                }
                else{
                    toastr.warning("No. of days must be greater than or equal to 1");
                }
            }
            else if($('#pooja-list #no_of_weeks').is(':focus') == true){
                if($('#pooja-list #no_of_weeks').val().length > 0){
                    $('#prasadam').focus();
                }
                else{
                    toastr.warning("No. of weeks must be greater than or equal to 1");
                }
            }
            else if($('#pooja-list #no_of_months').is(':focus') == true){
                if($('#pooja-list #no_of_months').val().length > 0){
                    $('#prasadam').focus();
                }
                else{
                    toastr.warning("No. of months must be greater than or equal to 1");
                }
            }
            else if($('#pooja-list #prasadam').is(':focus') == true){
                $('#deity_id').focus();
            }
            else if($('#pooja-list #deity_id').is(':focus') == true){
                if($('#pooja-list #deity_id').val().length > 0){
                    $('#search-pooja').focus();
                }
                else{
                    toastr.warning("Please select a deity");
                }
            }
            else if($('#pooja-list #search-pooja').is(':focus') == true){
                if($('#pooja-list #search-pooja').val().length > 0){
                    $('#name').focus();
                }
                else{
                    toastr.warning("Please select a pooja");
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
            else if($('#pooja-list #search-star').is(':focus') == true){
                if($('#pooja-list #search-star').val().length > 0){
                    $('#pooja-list #qty').focus();
                }
                else{
                    toastr.warning("Please select a star");
                }
            }
            else if($('#pooja-list #qty').is(':focus') == true){
                if($('#pooja-list #qty').val().length > 0){
                    $('#pooja-list #time').focus();
                }
                else{
                    toastr.warning("Quantity must be greater than or equal to 1");
                }
            }
            else if($('#pooja-list #time').is(':focus') == true){
                if($('#pooja-list #time').val().length > 0){
                    $('#pooja-list #add-btn').focus();
                }
                else{
                    toastr.warning("Please select a time");
                }
            } 
            else if($('#pooja-list #add-btn').is(':focus') == true){
                savePoojaDetails()
                showData()
                $('#schedule_type').focus()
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
            previewDetails();
            console.log('F1');
        }
        if( e.keyCode == 27 ) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will lose all the data you have entered.',
                showCancelButton: true,
                confirmButtonText: 'Yes',
            }).then((result) => {
                if(result.value) {
                    localStorage.clear()
                    location.reload()
                }
            })
            console.log('F2');
        }
    }, false); 
    
    // Calculate End Date
    const setEndDate = (startDate, scheduleType, count=null) => {
        if (scheduleType == 'daily') {
            // daily

            let days = count ?? parseInt($('#no_of_days').val())
            endDate = new Date(startDate.getTime() + days * 24 * 60 * 60 * 1000)
            endDate = endDate.toISOString().substring(0, 10)
        } else if (scheduleType == 'weekly') {
            // weekly

            let weeks = count ?? parseInt($('#no_of_weeks').val())
            endDate = new Date(startDate.getTime() + weeks * 7 * 24 * 60 * 60 * 1000)
            endDate = endDate.toISOString().substring(0, 10)
        } else if (scheduleType == 'monthly') {
            // monthly

            let months = count ?? parseInt($('#no_of_months').val())
            endDate = new Date(startDate.getFullYear(), startDate.getMonth() + months, startDate.getDate());
            endDate = endDate.toISOString().substring(0, 10)
        } else if (scheduleType == 'other') {
            // others

            let months = count ?? parseInt($('#no_of_months').val())
            endDate = new Date(startDate.getFullYear(), startDate.getMonth() + months, startDate.getDate());
            endDate = endDate.toISOString().substring(0, 10)
        }

        $('#end_date').val(endDate)
    }

    $('.count').on('input', (e) => {
        let count = parseInt(e.target.value)
        setEndDate(startDate, scheduleType, count)
    })

    $(document).ready(() => {
        // localStorage.clear()

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#schedule_type').focus();
        // $('.name').on('input', function() {  this.value = this.value.replace(/[^A-Za-z]/g, '') });

        let restart = sessionStorage.getItem("restart")

        restart ? ( sessionStorage.clear(), toastr.success('Successfully created an entry!')) : ''

        scheduleType = $('.schedule_type').val()
        $('.schedule_row th').each((i, e) => {
                $(e).removeClass('d-none')
                !$(e).hasClass(scheduleType) ? ($(e).addClass('d-none'), $(e).val('')) : ''
        })

        startDate = new Date($('#start_date').val())
        
        setEndDate(startDate, scheduleType)


        $('.schedule_type').on('change', (e) => {
            scheduleType = e.target.value

            $('.schedule_row th').each((i, e) => {
                $(e).removeClass('d-none')
                !$(e).hasClass(scheduleType) ? $(e).addClass('d-none') : ''
            })

            startDate = new Date($('#start_date').val())
            
            setEndDate(startDate, scheduleType)
        })
        
        showData()
        let devotee = localStorage.getItem('devotee')
        devotee = JSON.parse(devotee)
        devotee ? setDevotee(devotee) : '';

        let poojaDetails = localStorage.getItem('pooja_details')
        poojaDetails ? $('#discardBtn').removeClass('d-none') : $('#discardBtn').addClass('d-none')
    });


    $('#previewBtn').on('click', () => {
        if($('#devotee_id').length) {
            if($('#devotee_id').val().length > 0){
                previewDetails();
            }
            else{
                toastr.warning("Please select a devotee");
            }
        }
        else{
            toastr.warning("Please select a devotee");
        }
    })

    $('#discardBtn').on('click', () => {
        Swal.fire({
            title: 'Are you sure?',
            text: 'You will lose all the data you have entered.',
            showCancelButton: true,
            confirmButtonText: 'Yes',
        }).then((result) => {
            if(result.value) {
                localStorage.clear()
                location.reload()
            }
        })
    })

    
      
});