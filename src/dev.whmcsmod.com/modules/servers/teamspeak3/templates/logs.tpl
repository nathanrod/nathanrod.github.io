 <script type='text/javascript'>
     reinstall_warning = "{$tlang->reinstall_warning}";
     reset_warning = "{$tlang->reset_warning}";
 </script>

<script type='text/javascript' src='modules/servers/teamspeak3/js/app.js'></script>
<div class="tab-pane" id="logs" style="text-align:left">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
        </li>
        <li class="active breadcrumb-item">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=logs">Logs</a>
        </li>
    </ol>

         <form action="clientarea.php?action=productdetails" method="post">
             <input type="hidden" name="token" value="{$token}" />
             <input type="hidden" name="id" value={$serviceid}/>
             <input type="hidden" name="modop" value="custom" />
             <input type="hidden" name="a" value="vlogs" />
             <table class="table  table-bordered table-condensed table-list">
                    {foreach from=$logs->data item=log}
                        <TR>
                        <TD>{$log.l} </TD>
                        </TR>
                    {/foreach}
            </table>

        </form>
</div>

