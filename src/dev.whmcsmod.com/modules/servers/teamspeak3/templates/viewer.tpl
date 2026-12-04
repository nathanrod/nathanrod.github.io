 <script type='text/javascript'>
     reinstall_warning = "{$tlang->reinstall_warning}";
     reset_warning = "{$tlang->reset_warning}";
 </script>

<script type='text/javascript' src='modules/servers/teamspeak3/js/app.js'></script>
<div class="tab-pane" id="viewer" style="text-align:left">
    <ol class="breadcrumb">
        <li  class="breadcrumb-item">
            <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
        </li>
        <li  class="breadcrumb-item active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=viewer">Viewer</a>
        </li>
    </ol>
    <div class="alert alert-info">{$tlang->viewer_description}</div>
    <code>
        &lt;span id="teamspeak_viewer" &gt;&lt;/span&gt;
        &lt;script type="text/javascript" &gt;
        {literal}
            (function() {
                document.getElementById("teamspeak_viewer").innerHTML = '&lt;object type="text/html" data="{/literal}{$html_viewer_path}{$html_viewer_file}{literal}" &gt&lt;/object&gt';
            })();
        {/literal}
        &lt;/script&gt;
    </code>
</div>

