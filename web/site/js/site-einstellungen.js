/****** Site - Contact ******/
if(document.getElementById('settings'))ajaxSettings('','settings','settingsPreloader','settingsForm','settings.php','standard');
//Settings AJAX Loader
function ajaxSettings(cssidouter,cssidinner,cssidpreloader,cssidform,file,job,redirurl="") {
    if(document.getElementById(cssidpreloader))document.getElementById(cssidpreloader).style.display="block";
    if(document.getElementById(cssidouter))document.getElementById(cssidouter).style.display="block";
    const xhttp = new XMLHttpRequest();
    xhttp.open("POST", "/web/site/"+file, true);
    xhttp.onload = function() {
        document.getElementById(cssidpreloader).style.display="none";
        document.getElementById(cssidinner).innerHTML = this.responseText;
        if(redirurl!="" && document.getElementById("logo-upload-ready")){
            var redir = document.getElementById("redir");
            redir.setAttribute("action", redirurl);
            redir.submit();
        }
        setSettings();
    }
    //Send
    if(job=="serialize"){
        var formElement = document.getElementById(cssidform);
        var form_data = new FormData(formElement);
        xhttp.send(form_data);
    }else if(job=="standard"){
        xhttp.send();
    }
}
//Settings Function
setSettings();
function setSettings(){
    //Prevent Form
    if(document.getElementById("settingsForm"))document.getElementById("settingsForm").addEventListener("submit", preventForm, true);
    //Settings Button
    if(document.getElementById("settings-button")){
        const settingsButton = document.getElementById("settings-button");
        settingsButton.addEventListener("click", (event) => {
            var settingsurl = settingsButton.dataset.settingsurl;
            ajaxSettings('','settings','settingsPreloader','settingsForm','settings.php','serialize',settingsurl)
        });
    }
}
