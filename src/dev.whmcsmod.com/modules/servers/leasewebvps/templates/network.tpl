<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<div class="tab-pane" id="network">
    <div>

    <nav aria-label="breadcrumb">
         <ol class="breadcrumb">
             <li class="breadcrumb-item">
                 <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
             </li>
             <li class="breadcrumb-item active">
                  <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=network">{$lang.breadcrumb.network}</a>
             </li>
         </ol>
    </nav>


<div class="card">
  <div class="card-header">
      {$lang.network.current_bandwidth_usage}
  </div>
  <div class="card-body">
    <p class="card-text">
        <div id="chart-current-month"></div>
    </p>
  </div>
</div>

 <div class="card">
   <div class="card-header">
       {$lang.network.last_month_bandwidth_usage}
   </div>
   <div class="card-body">
     <p class="card-text">
         <div id="chart-last-month"></div>
     </p>
   </div>
 </div>

{literal}
<script type="text/javascript">
    {/literal} var currentMonth = {$bandwidthCurrentMonth}; {literal}
    {/literal} var lastMonth = {$bandwidthLastMonth}; {literal}
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawCharts);
    function drawCharts() {
        var totalInCurrent = 0;
        var totalOutCurrent = 0;
        var totalInLast = 0;
        var totalOutLast = 0;
        var dataCurrent = new google.visualization.DataTable();
        dataCurrent.addColumn('datetime', 'Day');
        dataCurrent.addColumn('number', 'Incoming');
        dataCurrent.addColumn('number', 'Outgoing');
        for( v in currentMonth.body.metrics.upPublic.values ){
            var fixDate = new Date(currentMonth.body.metrics.upPublic.values[v].timestamp);
            var outgoing =  parseFloat(( currentMonth.body.metrics.upPublic.values[v].value /  (1000 * 1000 * 1000) ).toFixed(2));
            var incoming =  parseFloat(( currentMonth.body.metrics.downPublic.values[v].value / (1000 * 1000 * 1000)  ).toFixed(2));
            dataCurrent.addRow( [ fixDate, incoming, outgoing]);
            totalInCurrent += incoming;
            totalOutCurrent += outgoing;
        }
        var chartCurrent = new google.visualization.LineChart(document.getElementById('chart-current-month'));
        var options = {
              title: "Total in/out: " + parseFloat(totalOutCurrent.toFixed(2)) + "GB (" + (parseFloat(totalOutCurrent.toFixed(2)) / 1000).toFixed(3) + " TB) / " + parseFloat(totalInCurrent.toFixed(2)) + " GB( " + (parseFloat(totalInCurrent.toFixed(3)) / 1000).toFixed(3) + " TB)",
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
        for( v in lastMonth.body.metrics.upPublic.values ){
             var fixDate = new Date(lastMonth.body.metrics.upPublic.values[v].timestamp);
             var outgoing =  parseFloat(( lastMonth.body.metrics.upPublic.values[v].value / (1000 * 1000 * 1000) ).toFixed(2));
             var incoming =  parseFloat(( lastMonth.body.metrics.downPublic.values[v].value / (1000 * 1000 * 1000)  ).toFixed(2));
             dataLast.addRow( [ fixDate, incoming, outgoing]);
             totalInLast += incoming;
             totalOutLast += outgoing;
        }

        var chartLast = new google.visualization.LineChart(document.getElementById('chart-last-month'));        
        var options = {
             title: "Total in/out: " + parseFloat(totalOutLast.toFixed(2)) + "GB ( " + (parseFloat(totalOutLast.toFixed(3)) / 1000).toFixed(3) + " TB) / " + parseFloat(totalInLast.toFixed(2)) + " GB ( " + ( parseFloat(totalInLast.toFixed(3)) / 1000).toFixed(3) + " TB)",
             series: {
             0: { color: 'blue' },
             1: { color: '#e7711b' },
           }
         };
        chartLast.draw(dataLast, options);
    }
</script>
{/literal}
