<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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

<ul class="nav">
     {foreach from=$regions item=region key=label}
         <li class="nav-item" style="margin-right:5px;">
             <a class="nav-link active  btn-primary" href="#" data-region="{$label}" onClick="javascript:displayReport(this);">{$region|upper}</a>
         </li>
     {/foreach}
</ul>



{foreach from=$regions item=region key=label}
 <div id="reports-{$label}" style="display:none;" >
 <h3>{$region|upper}</h3>
  <a href ="#" data-region="{$label}" onClick="javascript:downloadCsv(this);"><i class="fa-solid fa-file-export"> Export to CSV </i></a>
 <hr>

 <h4>Current month usage</h4></a>
 <div id="chart-current-month-{$label}"></div>
 <script>
 
//Load initial data
data{$label} = {
        currentIncoming: JSON.parse(atob("{$reports[$label]->current_incoming}")),   
        currentOutgoing: JSON.parse(atob("{$reports[$label]->current_outgoing}")),
        lastIncoming: JSON.parse(atob("{$reports[$label]->last_outgoing}")),
        lastOutgoing: JSON.parse(atob("{$reports[$label]->last_incoming}")),

};
//Load graphs

function loadGraph(label,metricIn,metricOut){ // 'chart-current-month-
{literal}
     google.charts.load('current', {'packages':['corechart']});
     google.charts.setOnLoadCallback(drawCharts);
     function drawCharts() {
         var totalInCurrent = 0;
         var totalOutCurrent = 0;
         var dataCurrent = new google.visualization.DataTable();
         dataCurrent.addColumn('datetime', 'Day');
         dataCurrent.addColumn('number', 'Incoming');
         dataCurrent.addColumn('number', 'Outgoing');
         for( v in {/literal}metricOut{literal} ){
             var fixDate = new Date({/literal}metricOut[v]{literal}.timestamp);
             var incoming =  parseFloat(( {/literal}metricOut[v].value{literal} /  (1000 * 1000 * 1000) ).toFixed(2));
             var outgoing =  parseFloat(( {/literal}metricIn[v].value{literal} / (1000 * 1000 * 1000)  ).toFixed(2));
             console.log(incoming);
             dataCurrent.addRow( [ fixDate, incoming, outgoing]);
             totalInCurrent += incoming;
             totalOutCurrent += outgoing;
         }
         //Load data on component
         var chartCurrent = new google.visualization.LineChart(document.getElementById(label));
         var options = {
               title: "Total in/out: " + parseFloat(totalInCurrent.toFixed(2)) + "GB (" + (parseFloat(totalInCurrent.toFixed(2)) / 1000).toFixed(3) + " TB) / " + parseFloat(totalOutCurrent.toFixed(2)) + "    GB( " + (parseFloat(totalOutCurrent.toFixed(3)) / 1000).toFixed(3) + " TB)",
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







<h4>Last month usage</h4>

   <div id="chart-last-month-{$label}"></div>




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
        loadGraph("chart-last-month-" + region, data.lastOutgoing,data.lastIncoming);
    }

    function downloadCsv(e){
        let region = e.dataset.region;
        let data = window["data" + region];
        let csvContent = "data:text/csv;charset=utf-8,";
        let rows = [
            [
            "Day",
            "Current month IN(TB)",
            "Current month OUT(TB)",
            "Last month IN(TB)",
            "Last month OUT(TB)",
            ]
        ];
        for (var i = 0; i < 31; i++) {
            if(typeof data.currentIncoming[i] === 'undefined') {
                data.currentIncoming[i] = { value: 0};
                data.currentOutgoing[i] = { value: 0};
            }
            if(typeof data.lastIncoming[i] === 'undefined') {
                data.lastIncoming[i] = { value: 0};
                data.lastOutgoing[i] = { value: 0};
            }
            newRow = [
                i + 1,
                parseFloat(data.currentIncoming[i].value / (1000 * 1000 * 1000 * 1000)).toFixed(2),
                parseFloat(data.currentOutgoing[i].value / (1000 * 1000 * 1000 * 1000)).toFixed(2),
                parseFloat(data.lastOutgoing[i].value / (1000 * 1000 * 1000 * 1000)).toFixed(2),
                parseFloat(data.lastIncoming[i].value / (1000 * 1000 * 1000 * 1000)).toFixed(2),
            ]
            rows.push(newRow);
        }
        rows.forEach(function(rowArray) {
            let row = rowArray.join(",");
            csvContent += row + "\r\n";
        });
        var encodedUri = encodeURI(csvContent);
        window.open(encodedUri);
    }
</script>
