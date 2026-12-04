function drawCharts() {
    var totalInCurrent = 0;
    var totalOutCurrent = 0;
    var totalInLast = 0;
    var totalOutLast = 0;
    var dataCurrent = new google.visualization.DataTable();
    dataCurrent.addColumn('datetime', 'Day');
    dataCurrent.addColumn('number', 'Incoming');
    dataCurrent.addColumn('number', 'Outgoing');
    for( v in currentMonth.metrics.UP_PUBLIC.values ){
        var fixDate = new Date(currentMonth.metrics.UP_PUBLIC.values[v].timestamp);
        var incoming =  parseFloat(( currentMonth.metrics.DOWN_PUBLIC.values[v].value / (1000*1000*1000) ).toFixed(2));
        var outgoing =  parseFloat(( currentMonth.metrics.UP_PUBLIC.values[v].value / (1000*1000*1000) ).toFixed(2));
        dataCurrent.addRow( [ fixDate, incoming, outgoing]);
        totalInCurrent += incoming;
        totalOutCurrent += outgoing;
    }
    var chartCurrent = new google.visualization.LineChart(document.getElementById('chart-current-month'));
    var options = {
        title: "Total in/out: " + parseFloat(totalInCurrent.toFixed(2)) + "GB ( " + (parseFloat(totalInCurrent.toFixed(3)) / 1000).toFixed(3) + " TB) / " + parseFloat(totalOutCurrent.toFixed(2)) + " GB (" + ( parseFloat(totalOutCurrent.toFixed(3)) / 1000).toFixed(3) + " TB)",
        series: {
            0: { color: 'blue' },
            1: { color: '#e7711b' },
        }
     };
     chartCurrent.draw(dataCurrent, options);


     var dataLast = new google.visualization.DataTable();
     dataLast.addColumn('datetime', 'Day');
     dataLast.addColumn('number', 'Incoming');
     dataLast.addColumn('number', 'Outgoing');
     for( v in lastMonth.metrics.UP_PUBLIC.values ){
         var fixDate = new Date(lastMonth.metrics.UP_PUBLIC.values[v].timestamp);
         var outgoing =  parseFloat(( lastMonth.metrics.UP_PUBLIC.values[v].value / (1000*1000*1000) ).toFixed(2));
         var incoming =  parseFloat(( lastMonth.metrics.DOWN_PUBLIC.values[v].value / (1000*1000*1000) ).toFixed(2));
         dataLast.addRow( [ fixDate, incoming, outgoing]);
         totalInLast += incoming;
         totalOutLast += outgoing;
     }
     var chartLast = new google.visualization.LineChart(document.getElementById('chart-last-month'));
     var options = {
         title: "Total in/out: " + parseFloat(totalOutLast.toFixed(2)) + "GB ( " + ( parseFloat(totalOutLast.toFixed(3)) / 1000 ).toFixed(3) +   " TB) / " + parseFloat(totalInLast.toFixed(2)) + " GB ( " + (parseFloat(totalInLast.toFixed(3)) / 1000).toFixed(3)  + " TB )",
         series: {
             0: { color: 'blue' },
             1: { color: '#e7711b' },
         }
     };
     chartLast.draw(dataLast, options);
}

$(function() {
    $('#partitionMode').change(function(e){
        if( $('#partitionMode').val() == 'custom' ){
            $('#partitions-table').removeClass('hidden');
        }else{
            $('#partitions-table').addClass('hidden');
        }
    });

    $(document).on("click",".remove-button",function(event) {
            $(this).parent().parent().remove();
    });

    $( ".add-partition-button" ).click(function(event) {
        $('#partitions tr:last').after('<tr>' + $('#empty-partition-row').html() + '</tr>');
    });
});
