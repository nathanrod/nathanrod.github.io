
function importInvoices( clientId, clientUuid, bulk){
    console.log('Importing all invoices for client ' + clientId);
    $.ajax({
        url: 'addonmodules.php?module=chartmogul&action=importinvoices&uuid=' + clientUuid + '&clientId=' + clientId,
        data: '',
        success: function( response ){
            if( !response.completed ){
                    var text = "<div class='alert alert-info'>Client id " + clientId + " imported successfully, please wait ... <i class='fa fa-cog fa-spin fa-2x fa-fw'></i></div>";
                    $('#import-modal-body').html(text);
                    importInvoices( response.clientId, response.clientUuid, bulk );
                }else{
                    //Clients imported
                    $.ajax({
                        url: 'addonmodules.php?module=chartmogul&action=updateimportstatus&cid=' + response.clientId + '&bulk=' + bulk,
                        data: '',
                        success: function( response ){
                                var text = "<div class='alert alert-success'>Import completed!</div>";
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
                }

        },
        dataType: 'json'
    });



}

function importInvoice( clientId, clientUuid, invoiceId, customers){
    var bulk = true;
    console.log('Importing invoice ' + invoiceId + ' for client ' + clientId);
    $.ajax({
            url: 'addonmodules.php?module=chartmogul&action=importinvoice&iid=' + invoiceId + '&uuid=' + clientUuid + '&clientId=' + clientId,
            data: '',
            success: function( response ){
                if( !response.completed && response.invoiceId ){
                    var text = "<div class='alert alert-info'>Client id " + clientId + " invoice " + response.invoiceId + " imported successfully, please wait ... <i class='fa fa-cog fa-spin fa-2x fa-fw'></i></div>";
                    $('#import-modal-body').html(text);
                    importInvoice( response.clientId, response.clientUuid,response.invoiceId, customers );
                }else{
                    //Client imported
                    var text = "<div class='alert alert-info'> Client " + response.clientId + " import completed, please wait ... <i class='fa fa-cog fa-spin fa-2x fa-fw'></i></div></div>";
                    $('#import-modal-body').html(text);

                    $.ajax({
                        url: 'addonmodules.php?module=chartmogul&action=updateimportstatus&cid=' + response.clientId + '&bulk=' + bulk,
                        data: '',
                        success: function( response ){
                            if( customers.length ){
                                importClients( customers );
                            }else{
                                var text = "<div class='alert alert-success'>Import completed!</div>";
                                $('#import-modal-body').html(text);
                            }


                        },
                        error: function( jqXHR, textStatus, errorThrown ){
                            console.log('Error: ' + jqXHR.responseText);
                            $('#import-modal-body').html('');
                            var text = '<div class="alert alert-danger">' + JSON.stringify(jqXHR.responseText) + '</div>';
                            $('#import-modal-body').html(text);
                        },
                        dataType: 'json'
                    });
                }
            },
            dataType: 'json'
    });
}


function importClient( customers ){
    var customerId = customers.shift();
        $('#import-modal').modal();
        $.ajax({
            url: 'addonmodules.php?module=chartmogul&action=importclient&cid=' + customerId,
            data: '',
            success: function( response ){
                if( response.result == 'error' ){
                    console.log('Error: ' + response.message);
                    $('#import-modal-body').html('');
                    var text = '<div class="alert alert-danger">' + JSON.stringify(response.message) + '</br>' + Date().valueOf() + '</div>';
                    $('#import-modal-body').html(text);
                    return;
                }
                var clientUuid = response.message
                importInvoice( customerId, clientUuid, 0,customers);

            },
            error: function( jqXHR, textStatus, errorThrown ){
                console.log('Error: ' + jqXHR.responseText);
                $('#import-modal-body').html('');
                var text = '<div class="alert alert-danger">' + JSON.stringify(jqXHR.responseText) +  '</br>' + Date().valueOf() +  '</div>';
                $('#import-modal-body').html(text);
            },
            dataType: 'json'
        });
}

function importClients(customers){
    $('#import-modal').modal();
    importClient( customers );
}

function importPlans(products){
    $('#import-modal').modal();
    importPlan( products);
}


function importPlan( products ){
    if(products[0] == 'filter'){
        products.shift();
    }
    var productId = products.shift();
    $.ajax({
        url: 'addonmodules.php?module=chartmogul&action=importplan&pid=' + productId,
        data: '',
        success: function( response ){
            $('#import-modal-body').html('');
            var text = '<div class="alert alert-success">Plan id imported: ' + response.message + '</div>';
            if( !products.length ){
                text += "<div class='alert alert-success'>Import completed!</div>";
            }else{
                text += "<div class='alert alert-info'>Processing next batch please wait... <i class='fa fa-cog fa-spin fa-2x fa-fw'></i></div>";
                importPlan( products );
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
}


$('#start-import').click(function(){
    $('#import-modal-body').html('<div class="alert alert-info">Processing import batch please wait....<i class="fa fa-cog fa-spin fa-2x fa-fw"></i></div></div>');
    importClients(0);
});

$('#resume-import').click(function(){
    $('#import-modal-body').html('<div class="alert alert-info">Processing import batch please wait....<i class="fa fa-cog fa-spin fa-2x fa-fw"></i></div></div>');
    importClients();
});
$('#import-modal').on('hidden.bs.modal', function () {
    //location.reload();
})

$('#start-import-plans').click(function(){
    $('#import-modal-body').html('<div class="alert alert-info">Processing product synchronization please wait....<i class="fa fa-cog fa-spin fa-2x fa-fw"></i></div></div>');
    var productIds = [];
    var products =  $(":checkbox:checked");
    products.each(function() {
        productIds.push($(this).val());
    });
    importPlans( productIds );
});

$('#start-client-import').click(function(){
    var clientId = $('#client-id').val();
    $('#import-modal-body').html('<div class="alert alert-info">Processing client synchronization please wait....<i class="fa fa-cog fa-spin fa-2x fa-fw"></i></div></div>');
    var customerIds = [];
    var customers =  $(":checkbox:checked");
    customers.each(function() {
        if( $(this).val() != 'on'){
            customerIds.push($(this).val());
        }
    });
    if( customerIds[0] == 'filter' ){
        customerIds.shift();
    }
    importClients( customerIds );
});


