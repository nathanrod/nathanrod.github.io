<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<h2>Bandwidth reports</h2>

 <div class="row">
     <div class="col-sm-4">
         <form method="post" action="clientarea.php?action=productdetails">
             <input type="hidden" name="id" value="{$serviceid}" />
             <button type="submit" name="settings" class="btn btn-primary btn-block">
                 Notification settings
             </button>
         </form>
     </div>

 </div>


<hr>

<ul class="nav nav-pills">
    {foreach from=$regions item=region key=label}
        <li role="presentation" class="active"><a href="#" data-region = "{$label}" onClick="javascript:displayReport(this);">{$region|upper}</a></li>
    {/foreach}
    <li role="presentation" class="active" ><a href="#" data-region = "all" onClick="javascript:displayReport(this);">ALL REGIONS</a></li>
</ul>

{foreach from=$regions item=region key=label}
 <div id="reports-{$label}" style="display:none;" >
 <h3>{$region|upper}</h3>
 <hr>

 <h4>Current month usage</h4>
 <div id="chart-current-month-{$label}"></div>
 <script>
 
//Load initial data
data{$label} = {
        currentIncoming: JSON.parse(atob("{$reports[$label]->current_incoming}")),   
        currentOutgoing: JSON.parse(atob("{$reports[$label]->current_outgoing}")),
        currentAverageIn: JSON.parse(atob("{$reports[$label]->current_average_in}")),
        currentAverageOut: JSON.parse(atob("{$reports[$label]->current_average_out}")),
        currentPercentil95: JSON.parse(atob("{$reports[$label]->current_percentil95}")),
        lastIncoming: JSON.parse(atob("{$reports[$label]->last_incoming}")),
        lastOutgoing: JSON.parse(atob("{$reports[$label]->last_outgoing}")),
        lastAverageIn: JSON.parse(atob("{$reports[$label]->last_average_in}")),
        lastAverageOut: JSON.parse(atob("{$reports[$label]->last_average_out}")),
        lastPercentil95: JSON.parse(atob("{$reports[$label]->last_percentil95}")),

};


//Load graphs

function loadGraph(label,metricIn,metricOut){ // 'chart-current-month-
{literal}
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
         for( v in {/literal}metricOut{literal} ){
             var fixDate = new Date({/literal}metricOut[v]{literal}.timestamp);
             var outgoing =  parseFloat(( {/literal}metricOut[v].value{literal} /  (1000 * 1000 * 1000) ).toFixed(2));
             var incoming =  parseFloat(( {/literal}metricIn[v].value{literal} / (1000 * 1000 * 1000)  ).toFixed(2));
             dataCurrent.addRow( [ fixDate, incoming, outgoing]);
             totalInCurrent += incoming;
             totalOutCurrent += outgoing;
         }
         //Load data on component
         var chartCurrent = new google.visualization.LineChart(document.getElementById(label));
         var options = {
               title: "Total in/out: " + parseFloat(totalOutCurrent.toFixed(2)) + "GB (" + (parseFloat(totalOutCurrent.toFixed(2)) / 1000).toFixed(3) + " TB) / " + parseFloat(totalInCurrent.toFixed(2)) + "    GB( " + (parseFloat(totalInCurrent.toFixed(3)) / 1000).toFixed(3) + " TB)",
               series: {
               0: { color: 'blue' },
               1: { color: '#e7711b' },
             }
           };

         chartCurrent.draw(dataCurrent, options);
     }
}



        {/literal}
 </script>

 <h4>Current month average usage</h4>

 <div id="chart-current-month-average-{$label}"></div>



<h4>Last month usage</h4>

   <div id="chart-last-month-{$label}"></div>


 <h4>Last month average usage</h4>

  <div id="chart-last-month-average-{$label}"></div>

</div>

 {/foreach}


<script>
    function hideReports(){
    {foreach from=$regions item=region key=label}
              document.getElementById("reports-{$label}").style.display = "none";
         {/foreach}
    }
    function displayReport(e){

        hideReports();
        let region = e.dataset.region;
        let reportId = "reports-" + region;
        let data = window["data" + region];
        document.getElementById(reportId).style.display= "inline";
        loadGraph("chart-current-month-" + region, data.currentIncoming,data.currentOutgoing);
        loadGraph("chart-current-month-average-" + region, data.currentAverageIn,data.currentAverageOut);
        loadGraph("chart-last-month-" + region, data.lastIncoming,data.lastOutgoing);
        loadGraph("chart-last-month-average-" + region, data.lastAverageIn,data.lastAverageOut);
    }
</script>
