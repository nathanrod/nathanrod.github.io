$(document).ready(function(){
	var randomPasswordLength = 12;
    $("div[menuitemname='Service Details Overview']").hide();
    $(document).on('click','#generate-password',function(event){
        var password = generatePassword(randomPasswordLength);
        $('.password').val(password);
        $('.password2').val(password);
        document.getElementById('submit').disabled = false;
    });

    $(document).on('click','.dropdown-toggle',function(e){
        if( $(this).attr('aria-expanded') == "false"){
            $(this).parent().find('.dropdown-menu').attr("style", "display: none !important");
            console.log("close");
        }else{
            $(this).parent().find('.dropdown-menu').attr("style", "display: inline-block !important");
             console.log("open");
        }
    });
});

/**
 * Generate a random password
 * @link https://stackoverflow.com/a/1497512
 * @param (int) Length of the password (default: 12, min: 12)
 * @return (string) A random password
 */

function generatePassword( len ) {
    var length = (len)?(len):(12);
    var string = "abcdefghijklmnopqrstuvwxyz";
    let stringCaps = "ABCDEFGHIJQLMNOPQRSTUVWXYZ";
    var numeric = '0123456789';
    var password = "";
    var character = "";
    var crunch = true;
    while( password.length<length ) {
        entity1 = Math.ceil(stringCaps.length * Math.random()*Math.random());
        entity2 = Math.ceil(numeric.length * Math.random()*Math.random());
        entity3 = Math.ceil(string.length * Math.random()*Math.random());
        hold = string.charAt( entity1 );
        hold = (password.length%2==0)?(hold.toUpperCase()):(hold);
        character += hold;
        character += numeric.charAt( entity2 );
        character += stringCaps.charAt( entity3 );
        password = character;
    }
    password=password.split('').sort(function(){return 0.5-Math.random()}).join('');
    return password.substr(0,len);
}

/*
    POST redirect with CSRF tokens
*/
document.addEventListener('DOMContentLoaded', () => {
     document.querySelectorAll('.action-button').forEach(button => {
         button.addEventListener('click', event => {
             event.preventDefault(); // Prevent default anchor behavior
             const action = event.currentTarget.getAttribute('data-action');
             const token = event.currentTarget.getAttribute('data-token');
             const service = event.currentTarget.getAttribute('data-service');
             const params =  event.currentTarget.getAttribute('data-params');
             redirectWithPost(action, service, params, { token: token });
         });});
});
function redirectWithPost(action, serviceId, params, bodyParams) {
         let url = "clientarea.php?action=productdetails&id=" + serviceId + "&modop=custom&a=" + action;
         if(params){
             url += "&" + params;
         }
         const form = document.createElement('form');
         form.method = 'POST';
         form.action = url;

         for (const key in bodyParams) {
             if (bodyParams.hasOwnProperty(key)) {
                 const input = document.createElement('input');
                 input.type = 'hidden';
                 input.name = key;
                 input.value = bodyParams[key];
                 form.appendChild(input);
             }
         }

         document.body.appendChild(form);
         form.submit();
};

