$(document).ready(() => {
    let devotee_id = $('#scheduled-table').data('id')
    $('#scheduled-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/devotees/'+devotee_id+'/poojas/scheduled',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'date', name: 'date' },
            { data: 'deity.name', name: 'deity' },
            { data: 'pooja.name', name: 'pooja' },
            { data: 'name', name: 'name' },
            { data: 'star.name', name: 'star' },
            { data: 'qty', name: 'qty' },
            { data: 'rate', name: 'rate' },
            { data: 'amount', name: 'amount' },
            { data: 'time', name: 'time' },
        ],
    });
})