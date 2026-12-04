$(document).ready( function(){
    updateRaid();
});

$("[name='raid-level']").change( function(){
    updateRaid();
});

function updateRaid(){
    var raidLevel = $("[name='raid-level']").val();
    if( raidLevel > 0 ){
        $('#disk-1').hide();
        $('#disk-2').hide();
        $('#disk-3').hide();
        $('#disk-4').hide();
        $('#disk-5').hide();
        $('#disk-6').hide();
    }else{
        $('#disk-1').show();
        $('#disk-2').show();
        $('#disk-3').show();
        $('#disk-4').show();
        $('#disk-5').show();
        $('#disk-6').show();
    }
}
