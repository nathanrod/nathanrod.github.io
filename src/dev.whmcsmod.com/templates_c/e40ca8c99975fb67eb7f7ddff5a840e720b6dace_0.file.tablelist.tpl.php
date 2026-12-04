<?php
/* Smarty version 4.5.3, created on 2026-01-26 14:02:02
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/tablelist.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_697773da4a93a1_37401567',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e40ca8c99975fb67eb7f7ddff5a840e720b6dace' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/tablelist.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_697773da4a93a1_37401567 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/overwrites/tablelist.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/overwrites/tablelist.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['BASE_PATH_CSS']->value;?>
/dataTables.responsive.css">   
    <?php echo '<script'; ?>
 type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.js"><?php echo '</script'; ?>
>

    <?php if ((isset($_smarty_tpl->tpl_vars['filterColumn']->value)) && $_smarty_tpl->tpl_vars['filterColumn']->value) {?>
    <?php echo '<script'; ?>
 type="text/javascript">
        if (typeof(buildFilterRegex) !== "function") {
            
            <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'] == "enabled" && (isset($_smarty_tpl->tpl_vars['tableIncludes']->value))) {?>
                function buildFilterRegex(filterValue) {                
                    if (filterValue.indexOf('&') === -1) {
                        return '[~>]\\s*\\b' + jQuery.fn.dataTable.util.escapeRegex(filterValue) + '\\b\\s*[<~]';
                    } else {
                        var tempDiv = document.createElement('div');
                        tempDiv.innerHTML = filterValue;
                        return '\\s*\\b' + jQuery.fn.dataTable.util.escapeRegex(tempDiv.innerText) + '\\b\\s*';
                    }
                }
            <?php } else { ?>
                function buildFilterRegex(filterValue) {                
                    if (filterValue.indexOf('&') === -1) {
                        return '[~>]\\s*' + jQuery.fn.dataTable.util.escapeRegex(filterValue) + '\\s*[<~]';
                    } else {
                        var tempDiv = document.createElement('div');
                        tempDiv.innerHTML = filterValue;
                        return '\\s*' + jQuery.fn.dataTable.util.escapeRegex(tempDiv.innerText) + '\\s*';
                    }
                }
            <?php }?>
        }

        jQuery(document).ready(function () {
            if($('.main-content').hasClass('status-icons-enabled')){
                jQuery(".view-filter-btns .dropdown-menu a").click(function(e) {
                    var filterValue = jQuery(this).find("span").data('value');
                    var filterText = jQuery(this).find("span.filter-name").html().trim();
                    var filterIcon = jQuery(this).find("span.status-icon").html().trim();
                    var filterStatusClass = jQuery(this).find("span").data('status-class');
                    var filterStatusColor = jQuery(this).data('status-color');
                    var dataTable = jQuery('#table<?php echo $_smarty_tpl->tpl_vars['tableName']->value;?>
').DataTable();
                    var filterValueRegex;
                    $(this).closest('.dropdown-menu').find('.active').removeClass('active');
                    $(this).parent().addClass('active');
                    $(this).closest('.view-filter-btns').find('.dropdown-toggle span.filter-name').html(filterText);
                    $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status-icon').attr('class','status-icon').addClass('status-'+filterStatusClass).html(filterIcon);
                    if (filterValue == "all") {
                        dataTable.column(<?php echo $_smarty_tpl->tpl_vars['filterColumn']->value;?>
).search('').draw();
                        $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').addClass('hidden');
                        } else {
                        if (filterStatusColor != undefined){ 
                            $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').attr('style','--status-color:'+filterStatusColor).removeClass('hidden');
                        } else { 
                            $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').addClass('status-'+filterStatusClass).removeClass('hidden');
                        }

                        if (filterValue != undefined){ 
                            filterValueRegex = buildFilterRegex(filterValue);
                        } else { 
                            filterValueRegex = buildFilterRegex(filterText);
                        }

                        dataTable.column(<?php echo $_smarty_tpl->tpl_vars['filterColumn']->value;?>
)
                            .search(filterValueRegex, true, false, false)
                            .draw();
                    }
                    // Prevent jumping to the top of the page
                    // when no matching tag is found.
                    e.preventDefault();
                    
                });

            }else{
                jQuery(".view-filter-btns .dropdown-menu a").click(function(e) {
                var filterValue = jQuery(this).find("span").data('value');
                var filterText = jQuery(this).find("span").html().trim();
                var filterStatusClass = jQuery(this).find("span").data('status-class');
                var filterStatusColor = jQuery(this).data('status-color');
                var dataTable = jQuery('#table<?php echo $_smarty_tpl->tpl_vars['tableName']->value;?>
').DataTable();
                var filterValueRegex;

                $(this).closest('.dropdown-menu').find('.active').removeClass('active');
                $(this).parent().addClass('active');
                $(this).closest('.view-filter-btns').find('.dropdown-toggle span:not(.status)').text(filterText);
                if (filterValue == "all") {
                    dataTable.column(<?php echo $_smarty_tpl->tpl_vars['filterColumn']->value;?>
).search('').draw();
                    $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').addClass('hidden');
                    } else {
                    if (filterStatusColor != undefined){ 
                        $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').attr('style','--status-color:'+filterStatusColor).removeClass('hidden');
                    } else { 
                        $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').attr('class','status').addClass('status-'+filterStatusClass).removeClass('hidden');
                    }

                     if (filterValue != undefined){ 
                        filterValueRegex = buildFilterRegex(filterValue);
                    } else { 
                        filterValueRegex = buildFilterRegex(filterText);
                    }
                    //console.log(filterValueRegex);
                    dataTable.column(<?php echo $_smarty_tpl->tpl_vars['filterColumn']->value;?>
)
                        .search(filterValueRegex, true, false, false)
                        .draw();
                }
                // Prevent jumping to the top of the page
                // when no matching tag is found.
                e.preventDefault();
                
            });
            }
           
        });
       
    

        jQuery(document).ready(function () {
            jQuery(".sidebar .view-filter-btns a").click(function (e) {
                var filterValue = jQuery(this).find("span").not('.badge').html().trim(),
                    dataTable = jQuery('#table<?php echo $_smarty_tpl->tpl_vars['tableName']->value;?>
').DataTable(),
                    filterValueRegex;
                if (jQuery(this).hasClass('active')) {
                    <?php if (!(isset($_smarty_tpl->tpl_vars['dontControlActiveClass']->value)) || !$_smarty_tpl->tpl_vars['dontControlActiveClass']->value) {?>
                        jQuery(this).removeClass('active');                    
                    <?php }?>
                    dataTable.column(<?php echo $_smarty_tpl->tpl_vars['filterColumn']->value;?>
).search('').draw();
                } else {
                    <?php if (!(isset($_smarty_tpl->tpl_vars['dontControlActiveClass']->value)) || !$_smarty_tpl->tpl_vars['dontControlActiveClass']->value) {?>
                        jQuery('.view-filter-btns .list-group-item').removeClass('active');                    
                        jQuery(this).addClass('active');
                    <?php }?>
                    filterValueRegex = buildFilterRegex(filterValue);
                    dataTable.column(<?php echo $_smarty_tpl->tpl_vars['filterColumn']->value;?>
)
                        .search(filterValueRegex, true, false, false)
                        .draw();
                }

                // Prevent jumping to the top of the page when no matching tag is found.
                e.preventDefault();
            });
        });
        <?php echo '</script'; ?>
>   
    <?php }?>

    <?php echo '<script'; ?>
 type="text/javascript">
        function checkAll(){
            let checkAll = $('#selectAll');
            let checkboxes = $('.domids').not(':disabled');
            checkAll.on('ifChecked ifUnchecked', function(e) {
                if (e.type == 'ifChecked') {
                    checkboxes.iCheck('check');
                } else {
                    checkboxes.iCheck('uncheck');
                }
            });
            checkboxes.on('ifChanged', function(e){
                if(checkboxes.filter(':checked').length > 0){
                    $('#domainSelectedCounter').addClass('badge-primary');
                    $('.bottom-action-sticky').removeClass('hidden');           
                }
                else{
                    $('#domainSelectedCounter').removeClass('badge-primary');
                    $('.bottom-action-sticky').addClass('hidden');   
                }
                $('#domainSelectedCounter').text(checkboxes.filter(':checked').length);
                if(checkboxes.filter(':checked').length == checkboxes.length) {
                    checkAll.prop('checked', 'checked');
                } else {
                    checkAll.removeProp('checked');
                }
                checkAll.iCheck('update');
            });
        };

        var alreadyReady = false; // The ready function is being called twice on page load.
        <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'] == "enabled" && (isset($_smarty_tpl->tpl_vars['tableIncludes']->value))) {?>
            var saveState = false
        <?php } elseif ($_smarty_tpl->tpl_vars['saveState']->value) {?>
            var saveState = <?php echo $_smarty_tpl->tpl_vars['saveState']->value;?>

        <?php } else { ?>
            var saveState = true;
        <?php }?>

        <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_cache'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_cache'] == "displayed") {?>
            <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['table_cache_duration']))) {?>
                <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['table_cache_duration'] == "disabled") {?>
                    var saveState = false;
                    var stateDuration = 7200;
                    var noStartFilters = true;
                <?php } else { ?>
                    var stateDuration = <?php echo $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['table_cache_duration'];?>

                    var noStartFilters = false;
                <?php }?>
            <?php } else { ?>
                var stateDuration = 7200;
                var noStartFilters = false;
            <?php }?>
        <?php } else { ?>
            var noStartFilters = false;
            var stateDuration = 7200;
        <?php }?>

        jQuery(document).ready( function () {

            var table = jQuery("#table<?php echo $_smarty_tpl->tpl_vars['tableName']->value;?>
").DataTable({
                <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'] == "enabled" && (isset($_smarty_tpl->tpl_vars['tableIncludes']->value))) {?>
                    ajax: {
                        url: '<?php echo $_smarty_tpl->tpl_vars['ajaxUrl']->value;?>
',
                        data: function(d){
                            let checkbox = $('[data-inactive-services-checkbox]');
                            if (checkbox.length){
                                if (checkbox[0].checked){
                                    d.hideInactiveStatus = 1;
                                }
                            }
                        },
                        dataSrc: 'data'
                    },
                    processing: true,
                    serverSide: true,
                    columns: [
                        <?php if ((isset($_smarty_tpl->tpl_vars['tableIncludes']->value)) && file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/tables/".((string)$_smarty_tpl->tpl_vars['tableIncludes']->value)."/columns.tpl")) {?>                                   
                            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/tables/".((string)$_smarty_tpl->tpl_vars['tableIncludes']->value)."/columns.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?> 
                        <?php }?>
                    ], 
                    initComplete: function (settings, json) {
                        //console.log(json);
                    },   
                    drawCallback: function (settings) {
                        jQuery('.table-container').removeClass('loading');
                        jQuery('#tableLoading').addClass('hidden');
                    },
                    <?php if ((isset($_smarty_tpl->tpl_vars['tableIncludes']->value)) && file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/tables/".((string)$_smarty_tpl->tpl_vars['tableIncludes']->value)."/additionals.tpl")) {?>                                   
                        <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/tables/".((string)$_smarty_tpl->tpl_vars['tableIncludes']->value)."/additionals.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
                    <?php }?>
                <?php }?>
                "dom": '<"listtable"fit>pl',<?php if ((isset($_smarty_tpl->tpl_vars['noPagination']->value)) && $_smarty_tpl->tpl_vars['noPagination']->value) {?>
                "paging": false,<?php }?>
                "info": false,<?php if ((isset($_smarty_tpl->tpl_vars['noSearch']->value)) && $_smarty_tpl->tpl_vars['noSearch']->value) {?>
                "filter": false,<?php }?>
                "responsive": true,
                "oLanguage": {
                    "sEmptyTable":     "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['norecordsfound'];?>
",
                    "sInfo":           "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tableshowing'];?>
",
                    "sInfoEmpty":      "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tableempty'];?>
",
                    "sInfoFiltered":   "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tablefiltered'];?>
",
                    "sInfoPostFix":    "",
                    "sInfoThousands":  ",",
                    "sLengthMenu":     "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tablelength'];?>
",
                    "sLoadingRecords": "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tableloading'];?>
",
                    "sProcessing":     "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tableprocessing'];?>
",
                    "sSearch":         "",
                    "sZeroRecords":    "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['norecordsfound'];?>
",
                    "oPaginate": {
                        "sFirst":    "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tablepagesfirst'];?>
",
                        "sLast":     "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tablepageslast'];?>
",
                        "sNext":     "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tablepagesnext'];?>
",
                        "sPrevious": "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tablepagesprevious'];?>
"
                    }
                },
                "pageLength": 10,
                "order": [
                    [ <?php if ((isset($_smarty_tpl->tpl_vars['startOrderCol']->value)) && $_smarty_tpl->tpl_vars['startOrderCol']->value) {
echo $_smarty_tpl->tpl_vars['startOrderCol']->value;
} else { ?>0<?php }?>, "asc" ]
                ],
                <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'] == "enabled" && (isset($_smarty_tpl->tpl_vars['tableIncludes']->value))) {?>
                    "lengthMenu": [
                        [10, 25, 50],
                        [10, 25, 50]
                    ],
                <?php } else { ?>
                    "lengthMenu": [
                        [10, 25, 50, -1],
                        [10, 25, 50, "<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tableviewall'];?>
"]
                    ],
                <?php }?>
                "aoColumnDefs": [
                    {
                        "bSortable": false,
                        "aTargets": [ <?php if ((isset($_smarty_tpl->tpl_vars['noSortColumns']->value)) && $_smarty_tpl->tpl_vars['noSortColumns']->value !== '') {
echo $_smarty_tpl->tpl_vars['noSortColumns']->value;
}?> ]
                    },
                    {
                        "sType": "string",
                        "aTargets": [ <?php if ((isset($_smarty_tpl->tpl_vars['filterColumn']->value)) && $_smarty_tpl->tpl_vars['filterColumn']->value) {
echo $_smarty_tpl->tpl_vars['filterColumn']->value;
}?> ],
                    }
                    <?php if ((isset($_smarty_tpl->tpl_vars['tableIncludes']->value)) && file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/tables/".((string)$_smarty_tpl->tpl_vars['tableIncludes']->value)."/columnDefs.tpl")) {?>                                   
                        ,<?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/tables/".((string)$_smarty_tpl->tpl_vars['tableIncludes']->value)."/columnDefs.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?> 
                    <?php }?>
                ],
                "stateSave": saveState,
                "stateDuration": stateDuration,
                "autoWidth": false,
            });
               
            <?php if ((isset($_smarty_tpl->tpl_vars['filterColumn']->value)) && $_smarty_tpl->tpl_vars['filterColumn']->value) {?>
            // highlight remembered filter on page re-load
            if (!noStartFilters && table.state()){
                var rememberedFilterTerm = table.state().columns[<?php echo $_smarty_tpl->tpl_vars['filterColumn']->value;?>
].search.search;
            }
            if (rememberedFilterTerm && !alreadyReady) {
                // This should only run on the first "ready" event.
                if($('.main-content').hasClass('status-icons-enabled')){
                    jQuery(".view-filter-btns a > span").each(function(index) {
                        if (buildFilterRegex(jQuery(this).text().trim()) == rememberedFilterTerm) {
                            var filterValue = jQuery(this).data('value');
                            var filterStatusClass = jQuery(this).data('status-class');
                            var filterStatusColor = jQuery(this).parent().data('status-color');
                            var filterFullStatusClass = 'status-' + filterStatusClass;
                            var ifTicket = jQuery(this).data('status');
                            $(this).closest('li').addClass('active');
                            var icon = $(this).find('.status-icon').html();

                            $(this).closest('.view-filter-btns').find('.dropdown-toggle span:not(.status)').text(jQuery(this).text());
                            $('<span class="status-icon"></span>').insertAfter($(this).closest('.view-filter-btns').find('.dropdown-toggle span.status'));
                            if(ifTicket == 'ticket'){
                                $(this).closest('.view-filter-btns').find('.dropdown-toggle .status-icon').addClass(filterFullStatusClass).attr('data-status', 'ticket').append(icon);
                            }else{
                                $(this).closest('.view-filter-btns').find('.dropdown-toggle .status-icon').addClass(filterFullStatusClass).append(icon);
                            }
                            
                            if (filterStatusColor != 'undefined') {
                                $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').attr('style','--status-color:'+filterStatusColor).removeClass('hidden');
                            } 
                            else {
                                $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').addClass('status-'+filterStatusClass).removeClass('hidden');
                            }
                            $('#clearFilters').removeClass('hidden');
                        }
                    });
                }else{
                    jQuery(".view-filter-btns a span").each(function(index) {
                        if (buildFilterRegex(jQuery(this).text().trim()) == rememberedFilterTerm) {
                            var filterValue = jQuery(this).data('value');
                            var filterStatusClass = jQuery(this).data('status-class');
                            var filterStatusColor = jQuery(this).parent().data('status-color'); 
                            
                            $(this).closest('li').addClass('active');
                            $(this).closest('.view-filter-btns').find('.dropdown-toggle span:not(.status)').text(jQuery(this).text());
                            if (filterStatusColor != undefined) {
                                $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').attr('style','--status-color:'+filterStatusColor).removeClass('hidden');
                            } 
                            else {
                                $(this).closest('.view-filter-btns').find('.dropdown-toggle span.status').addClass('status-'+filterStatusClass).removeClass('hidden');
                            }
                            $('#clearFilters').removeClass('hidden');
                        }
                    });
                }
            }
            <?php }?>
            alreadyReady = true;
            if ($('#table-search').length > 0 && $('.dataTables_filter').length > 0){
                var searchTableVal = $('.dataTables_filter input').val();
                $('#table-search').val(searchTableVal);
                var searchVal = $('#table-search').val();
                table.search(searchVal, true).draw();
            }
            var searchTimeout = null;
            $('#table-search').on('keyup', function () {
               <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'] == "enabled") {?>  
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        table.search(this.value, true).draw();
                    }, 500);
                <?php } else { ?>
                    table.search(this.value, true).draw();
               <?php }?>
            });
            table.on('draw.dt', function () {
                $('body').find('input:not(.icheck-input):not(.switch__checkbox)').iCheck({
                    checkboxClass: 'checkbox-styled',
                    radioClass: 'radio-styled',
                    increaseArea: '40%'
                });
                checkAll();
                <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'] == "enabled") {?>
                    $('.bottom-action-sticky').addClass('hidden');
                    $('#selectAll').iCheck('uncheck');
                <?php }?>
            });  
            <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'] == "enabled" && (isset($_smarty_tpl->tpl_vars['tableIncludes']->value))) {?>
                table.on('preDraw', function () {
                    jQuery('.table-container').addClass('loading');
                    jQuery('#tableLoading').removeClass('hidden');
                });
            <?php }?>

            <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['enable_table_ajax_load'] == "enabled" && (isset($_smarty_tpl->tpl_vars['tableIncludes']->value))) {?>
                $('[data-inactive-services-checkbox]').on('change', function(){
                    table.column(0).search("", true, false, false).draw();    
                });
            <?php } else { ?>
                $('[data-inactive-services-checkbox]').on('change', function(){
                    if ($(this)[0].checked === true) {
                        table.column(0).search("lagomshowservice", true, false, false).draw();      
                    }
                    else {
                        table.column(0).search("", true, false, false).draw();    
                    }
                });
            
                <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "clientareaproducts") {?>
                    <?php if (!$_smarty_tpl->tpl_vars['hideInactiveServices']->value['inactiveServices'] && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value])) && $_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['config']['hideInactiveServices'] == "1" && !empty($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['config']['hideInactiveServicesStatus'])) {?>
                        table.column(0).search("lagomshowservice", true, false, false).draw();    
                    <?php } else { ?>
                        table.column(0).search("", true, false, false).draw();     
                    <?php }?>
                <?php }?>
                <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "clientareadomains") {?>
                    <?php if (!$_smarty_tpl->tpl_vars['hideInactiveServices']->value['inactiveDomains'] && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value])) && $_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['config']['hideInactiveServices'] == "1" && !empty($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['config']['hideInactiveServicesStatus'])) {?>
                        table.column(0).search("lagomshowservice", true, false, false).draw();    
                    <?php } else { ?>
                        table.column(0).search("", true, false, false).draw();     
                    <?php }?>
                <?php }?>
            <?php }?>



            $('.view-filter-btns .dropdown-menu a').on('click', function(e) {
                e.preventDefault();

                var filterName = $(this).find('span').data('value'),
                    filterText = $(this).text();

                if (filterName !== 'all') {
                    $('#clearFilters').removeClass('hidden');
                    $('.view-filter-btns > .btn > .filter-name').text(filterText);
                } else {
                    $('#clearFilters').addClass('hidden');
                    $('.view-filter-btns > .btn > .filter-name').text('<?php echo $_smarty_tpl->tpl_vars['rslang']->value->trans('generals.all_entries');?>
');
                }
            });

            $('#clearFilters').on('click', function() {
                table.state.clear();
                table.search('').columns().search('').draw();
                $('#clearFilters').addClass('hidden');
                $('.view-filter-btns > .btn > .filter-name').text('<?php echo $_smarty_tpl->tpl_vars['rslang']->value->trans('generals.all_entries');?>
');
                $('.view-filter-btns .dropdown-toggle .status').addClass('hidden');
                $('.view-filter-btns .dropdown-toggle .status-icon').find('svg').remove();
                $('.view-filter-btns ul li').removeClass('active');
            });

            let defaultFilters = $('[data-default-filter]');
            if (defaultFilters.length){
                let setFilter = defaultFilters.data('defaultFilter');
                let defaultTarget = $('.view-filter-btns .dropdown-menu').find('li[data-status="'+setFilter+'"]');
                if (defaultTarget.length){
                    defaultTarget.find('a').trigger('click');
                }
            }

            });
    <?php echo '</script'; ?>
>
<?php }
}
}
