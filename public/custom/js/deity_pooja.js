$(function() {
    
    toastr.options =  { "closeButton" : true,  "progressBar" : true  }
    
    // Assign Pooja

    $('#submit-btn').on('click', () => {
        let checked = 0
        let selectedRow = []
        $('tbody tr').each((i, e) => {
            let input = e.querySelector('.pooja_id')
            input.checked ? selectedRow.push(e) : ''
            input.checked ? checked+=1 : ''
        })
        
        var flag = 0;
        checked == 0 ? toastr.warning('Select at least one pooja') : (
            selectedRow.forEach(e => {
                let code = e.querySelector('.code')
                code.value.length == 0 ? (code.focus(),toastr.warning('Enter Code')) : (flag += 1)
            }),
            checked == flag ? $('#assign_pooja_form').submit() : ''
        )
    })
});