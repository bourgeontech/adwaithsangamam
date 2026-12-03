$(function() {

    var token = $('meta[name="csrf-token"]').attr('content');

    function calcGrandTotal(){
        var grandTotal = 0;
        $(".amt").each(function() {
            grandTotal += parseFloat($(this).val());
        });
        console.log($("h4#grand_total"));
        $("h4#grand_total").text(grandTotal.toFixed(2));
        $("input#grand_total").val(grandTotal.toFixed(2));
        var receivedAmount = $('#received_amount').val()
        $('h4#balance_amount').text((grandTotal-receivedAmount).toFixed(2))
        $('input#balance_amount').val((grandTotal-receivedAmount).toFixed(2))
   }


    function calculateRowProductData(){
        
        $('table tbody tr').each((i, e) => {
            var qty = $(e).find('.qty').val();
            var rate = $(e).find('.rate').val();
            var amt = parseFloat(qty) * parseFloat(rate);
            $(e).find('.amt').val(amt.toFixed(2));
        })
        
        calcGrandTotal();
        
    }

    const getFormData = () => {
        const tbody = document.querySelector('table tbody');
        const rows = tbody.querySelectorAll('tr');
        const formData = {};
        const addressData = {};

        $('#address_row input').each((index, input) => {
            console.log(input.name);
            // Get the input's name and value and add it to the current row object
            const name = input.name;
            const value = input.value;
            input.hasAttribute('name') ?
            addressData[name] = value : '';
        });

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
        const billingAddress = JSON.stringify(addressData);

        console.log(billingAddress);

        let payload = {
            '_token': token,
            'bill_date': $('input#bill_date').val(),
            'payment_mode': $('#payment_mode').val(),
            'total': $('input#grand_total').val(),
            'received': $('input#received_amount').val(),
            'devotee_id': $('#devotee_id').val(),
            'billing_address': JSON.parse(billingAddress),
            'data': JSON.parse(jsonString)
        }
        
        return payload;
    }

    const submitForm = () => {
        $.ajax({
            url: '/billing/schedule/store',
            type: 'post',
            dataType: 'json',
            data: getFormData(),
            success: function(data, status, xhr) {
                console.log(xhr.status);
                if(xhr.status == 200 ) {

                    toastr.success('Sucessfully generated the bill.')
                    
                    window.location.href = '/billing/schedule/create'
                    localStorage.clear()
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

    const submitAndPrintForm = () => {

        $.ajax({
            url: '/billing/schedule/store',
            type: 'post',
            dataType: 'json',
            data: getFormData(),
            success: function(data, status, xhr) {
                if(xhr.status == 200 ) {
                    toastr.success('Sucessfully generated the bill.')
                    window.open('/billing/schedule/'+data.id+'/print', '_blank').focus();

                    setTimeout(() => {
                        window.location.href = '/billing/schedule/create'
                        localStorage.clear()
                    }, 2000);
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

    // Remove row
    $("table tbody").on("click", ".remove", function(event) {
        rowindex = $(this).closest('tr').index();
        $(this).closest("tr").remove();
        calcGrandTotal();
    });

    $('#saveBillBtn').on('click', () => {
        submitForm()
    })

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

    $('#save_and_print').on('click', () => {
        submitAndPrintForm()
    })

    $(document).ready(() => {
        console.log($('#received_amount'));
        $('#received_amount').css('background-color', '#f4f3e2').css('border-color','#ee922d')

        let data = localStorage.getItem('preview_details')
        let devotee = localStorage.getItem('devotee')
        devotee = JSON.parse(devotee)
        $('#devotee').append(devotee.name)
        $('#devotee_id').val(devotee.id)
        console.log(devotee);
        $('#devotee-address-line-1').val(devotee.address_line_1)
        $('#devotee-address-line-2').val(devotee.address_line_2)
        $('#devotee-city').val(devotee.city)
        $('#devotee-state').val(devotee.state)
        $('#devotee-pincode').val(devotee.pincode)

        let details = JSON.parse(data)

        details.forEach((detail, index) => {
            let row = ''+
                    '<tr>'+
                        '<td>'+(parseInt(index) + 1)  +'</td>'+
                        '<td><input type="hidden" class="name" name="name" value="'+detail.name+'" />'+detail.name+'</td>'+
                        '<td><input type="hidden" class="star_id" name="star_id" value="'+detail.star_id+'" />'+detail.star+'</td>'+
                        '<td><input type="hidden" class="deity_id" name="deity_id" value="'+detail.deity_id+'" />'+detail.deity+'</td>'+
                        '<td><input type="hidden" class="pooja_id" name="pooja_id" value="'+detail.pooja_id+'" />'+detail.pooja+'</td>'+
                        '<td><input type="hidden" class="qty" name="qty" value="'+detail.qty+'" />'+detail.qty+'</td>'+
                        '<td><input type="hidden" class="rate" name="rate" value="'+detail.rate+'" /><input type="hidden" class="amt" name="amount" />'+detail.rate+'</td>'+
                        '<td><input type="hidden" class="pooja_date" name="pooja_date" value="'+detail.date+'" />'+detail.date+'</td>'+
                        '<td><input type="hidden" class="date_star" name="date_star" value="'+detail.date_star+'" />'+detail.date_star+'</td>'+
                        '<td><input type="hidden" class="time" name="time" value="'+detail.time+'" />'+detail.time+'</td>'+
                        '<td><button type="button" class="btn btn-danger remove">-</button></td>'+
                    '</tr>'
            $('tbody').append(row)
        });

        calculateRowProductData()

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
                window.location.href="/billing/schedule/create"
            }
        })
    })



    document.addEventListener("keydown", function(e) {

        if( e.keyCode == 27 ) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will lose all the data you have entered.',
                showCancelButton: true,
                confirmButtonText: 'Yes',
            }).then((result) => {
                if(result.value) {
                    localStorage.clear()
                    window.location.href="/billing/schedule/create"
                }
            })
        }
        if( e.keyCode == 112 ) {
            submitForm();
            console.log('F1');
        }
        if( e.keyCode == 113 ) {
            submitAndPrintForm
            console.log('F2');
        }
    }, false);
})