$('#servers-import').click(function(){
    $('#import-modal').modal();
        $.ajax({
            url: 'addonmodules.php?module=onlinenet&action=importservers',
            data: '',
            success: function( response ){
                $('#import-modal-body').html('');
                if( response.result == 'success' ){
                    text = "<div class='alert alert-success'>Import completed</div>";
                }else{
                    text = "<div class='alert alert-danger'>Cold not import: " + response.message + "</div>";
                }
                $('#import-modal-body').html(text);
            },
            error: function( jqXHR, textStatus, errorThrown ){
                console.log('Error: ' + jqXHR.responseText);
                $('#import-modal-body').html('');
                var text = '<div class="alert alert-danger">' + JSON.stringify(jqXHR.responseText) + '</div>';
                $('#import-modal-body').html(text);
            },
            dataType: 'json'
        });
   
});
