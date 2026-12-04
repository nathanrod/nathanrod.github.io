 $(document).ready( function () {
    var tableCustomers = $('#customers-table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": "addonmodules.php?module=chartmogul&action=ajaxclients",
        "responsive": true,
        "autoWidth": false,
        "columnDefs": [ {
            "width": "5px",
            "targets": 0,
            "orderable": false
        } ],
        "lengthMenu": [[10, 25, 50,100, -1], [10, 25, 50,100, "All"]]
    });

    var tableProducts = $('#products-table').DataTable({
         "processing": true,
         "serverSide": true,
         "ajax": "addonmodules.php?module=chartmogul&action=ajaxproducts",
         "responsive": true,
         "autoWidth": false,
         "columnDefs": [
             { "width": "5px", "targets": 0, "orderable": false }

         ],
         "lengthMenu": [[10, 25, 50,100, -1], [10, 25, 50,100, "All"]]
     });

    $('#select-all').on('click', function(){
        var rows = tableCustomers.rows({ 'search': 'applied' }).nodes();
        $('input[type="checkbox"]', rows).prop('checked', this.checked);
        var rows = tableProducts.rows({ 'search': 'applied' }).nodes();
        $('input[type="checkbox"]', rows).prop('checked', this.checked);
    });
 });

