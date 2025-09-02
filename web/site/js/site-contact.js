/****** Site - Einstellungen ******/
if(document.getElementById('settings'))ajaxSettings('','settings','settingsPreloader','settingsForm','settings.php','standard');
//Settings AJAX Loader
function ajaxContact(cssidouter,cssidinner,cssidpreloader,cssidform,file,job,redirurl="") {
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
        setContactForm();
    };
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
setContactForm();
function setContactForm(){
    //Prevent Form
    if(document.getElementById("contact-form"))document.getElementById("contact-form").addEventListener("submit", preventForm, true);
    //Settings Button
    if(document.getElementById("back-to-form")){
        const backToForm = document.getElementById("back-to-form");
        backToForm.addEventListener("click", (event) => {
            ajaxConnect('','contact-form-content','contact-form-preloader','contact-form','form.php','standard');
            scrollAnchor('form-top');
        });
    }
    if(document.getElementById("send-contact-form-button")){
        const sendContactFormButton = document.getElementById("send-contact-form-button");
        sendContactFormButton.addEventListener("click", (event) => {
            ajaxConnect('','contact-form-content','contact-form-preloader','contact-form','form.php','serialize');
            scrollAnchor('form-top');
        });
    }
}
