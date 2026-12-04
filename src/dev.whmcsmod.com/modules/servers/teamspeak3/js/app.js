$( document ).ready(function() {
    $("div[menuitemname='Service Details Overview']").hide();
    $(document).ready( function () {
        if( $('#table-bans').length){
            $('#table-bans').DataTable(
              {
                  "bLengthChange": false,
                  "bInfo": false,
                  "responsive": true
              }
            );
        }
        if( $('#table-tokens').length){
             $('#table-tokens').DataTable(
               {
                   "bLengthChange": false,
                   "bInfo": false,
                   "responsive": true
               }
             );
         }

    } );
});

