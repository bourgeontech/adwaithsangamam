$(document).ready(() => {
    let devotee_id = $('#payment-history-table').data('id')
    $('#payment-history-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/devotees/'+devotee_id+'/payment_history',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'bill_no', name: 'bill_no' },
            { data: 'bill_date', name: 'bill_date' },
            { data: 'amount', name: 'amount' },
            { data: 'payment_date', name: 'payment_date' },
        ],
    });
})