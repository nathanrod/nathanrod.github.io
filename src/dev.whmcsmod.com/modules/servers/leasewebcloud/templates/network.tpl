<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id={$serviceid}"><i class="fa fa-home"></i> {$lang.breadcrumb.home}</a></li>
    <li><span class="active">{$lang.breadcrumb.network}</span></li>
  </ul>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-area-chart lw-head-icon"></i>
      <h5>{$lang.network.current_bandwidth_usage}</h5>
    </div>
    <div style="padding:20px;">
      <div id="chart-current-month" style="min-height:260px;"></div>
    </div>
  </div>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-area-chart lw-head-icon"></i>
      <h5>{$lang.network.last_month_bandwidth_usage}</h5>
    </div>
    <div style="padding:20px;">
      <div id="chart-last-month" style="min-height:260px;"></div>
    </div>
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
              colors: ['#0284c7', '#e87722'],
              backgroundColor: 'transparent',
              chartArea: { width: '88%', height: '75%' },
              legend: { position: 'bottom' },
              hAxis: { textStyle: { color: '#64748b', fontSize: 11 } },
              vAxis: { textStyle: { color: '#64748b', fontSize: 11 } },
              titleTextStyle: { color: '#1e293b', fontSize: 13 }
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
        var optionsLast = {
             title: "Total in/out: " + parseFloat(totalOutLast.toFixed(2)) + "GB ( " + (parseFloat(totalOutLast.toFixed(3)) / 1000).toFixed(3) + " TB) / " + parseFloat(totalInLast.toFixed(2)) + " GB ( " + ( parseFloat(totalInLast.toFixed(3)) / 1000).toFixed(3) + " TB)",
             colors: ['#0284c7', '#e87722'],
             backgroundColor: 'transparent',
             chartArea: { width: '88%', height: '75%' },
             legend: { position: 'bottom' },
             hAxis: { textStyle: { color: '#64748b', fontSize: 11 } },
             vAxis: { textStyle: { color: '#64748b', fontSize: 11 } },
             titleTextStyle: { color: '#1e293b', fontSize: 13 }
           };
        chartLast.draw(dataLast, optionsLast);
    }
</script>
{/literal}
