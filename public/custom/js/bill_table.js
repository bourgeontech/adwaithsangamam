$(document).ready(() => {
    let devotee_id = $('#scheduled-table').data('id')
    $('#bill-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/devotees/'+devotee_id+'/bills',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'bill_no', name: 'bill_no' },
            { data: 'bill_date', name: 'bill_date' },
            { data: 'rate', name: 'rate' },
        ],
    });
})