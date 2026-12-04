var lwcImportXhr = null;

$('#servers-import').click(function(){
    // Reset modal to loading state
    $('#import-modal-body').html(
        '<div class="lwc-alert lwc-alert-info"><i class="fa fa-cog fa-spin"></i> Processing import batch, please wait&hellip;</div>'
    );
    $('#import-modal-cancel').show().prop('disabled', false).text('').prepend($('<i class="fa fa-times"></i>')).append(' Cancel');
    $('#import-modal').modal();

    lwcImportXhr = $.ajax({
        url: 'addonmodules.php?module=leasewebcloud&action=importservers',
        method: 'POST',
        data: { region: $('#import-region').val() },
        success: function( response ){
            lwcImportXhr = null;
            var text;
            if( response.result == 'success' ){
                text = "<div class='lwc-alert lwc-alert-success'><i class='fa fa-check-circle'></i> " + response.message + "</div>";
            }else{
                text = "<div class='lwc-alert lwc-alert-danger'><i class='fa fa-exclamation-circle'></i> Could not import: " + response.message + "</div>";
            }
            $('#import-modal-body').html(text);
            $('#import-modal-cancel').text('').prepend($('<i class="fa fa-times"></i>')).append(' Close');
        },
        error: function( jqXHR, textStatus ){
            if( textStatus === 'abort' ){ return; }
            lwcImportXhr = null;
            var text = '<div class="lwc-alert lwc-alert-danger"><i class="fa fa-exclamation-circle"></i> ' + JSON.stringify(jqXHR.responseText) + '</div>';
            $('#import-modal-body').html(text);
            $('#import-modal-cancel').text('').prepend($('<i class="fa fa-times"></i>')).append(' Close');
        },
        dataType: 'json'
    });
});

$(document).on('click', '#import-modal-cancel', function(){
    if( lwcImportXhr ){
        lwcImportXhr.abort();
        lwcImportXhr = null;
        $('#import-modal-body').html(
            '<div class="lwc-alert lwc-alert-warning"><i class="fa fa-ban"></i> Import cancelled.</div>'
        );
        $(this).text('').prepend($('<i class="fa fa-times"></i>')).append(' Close');
    } else {
        $('#import-modal').modal('hide');
    }
});
