/****** Vars ******/
const mobileBreakpoint="1024"; 
var imageDimensions = [];
var hasClass = false;
var initial = true;

/****** Execute ******/
window.onresize = windowEvent;
windowEvent();
scrollJob();
ajaxLogin('open');

/****** Custom Object Worker ******/
function objectWorker(){
    if(document.getElementById('bottomImage')) var bottomImageIsInView=viewPort('bottomImage','parallax');
}

/****** Resize Window Event ******/
function windowEvent() {
    objectWorker();
    if(window.innerWidth >= mobileBreakpoint){
        /************
         Desktop
         ************/
        initial = true;
        scrollJob();
    }else{
        /************
         Mobile
         ************/
    }
}

/****** Scroll Event ******/
document.addEventListener('scroll', (e) => {
    scrollJob();
    objectWorker();
});

/****** Scroll Function ******/
function scrollJob() {
    /* Header Fixed or Relative Position*/
    let lastKnownScrollPosition = window.scrollY;
    if(window.innerWidth >= mobileBreakpoint){
        if(lastKnownScrollPosition > 38 && (hasClass == false || initial == true)){
            //console.log("Fixed");
            if(document.getElementById("header"))document.getElementById("header").classList.add("headerScrolling");
            hasClass = true;
        }else if(lastKnownScrollPosition <= 38 && (hasClass == true || initial == true)){
            //console.log("Absolute");
            if(document.getElementById("header"))document.getElementById("header").classList.remove("headerScrolling");
            hasClass = false;
        }
        initial = false;
    }
}

/****** Burger Event ******/
var menuSwitch='closed';
document.getElementById("mobile-menu-button").onclick = function() {burger()};
function burger() {
    document.getElementById("mobile-menu-button").classList.toggle("rotate");
    if(menuSwitch=='closed'){
        document.getElementById("menu").classList.remove("closeMobileMenu");
        document.getElementById("menu").classList.add("openMobileMenu");
        menuSwitch='open'
    }else if(menuSwitch=='open'){
        document.getElementById("menu").classList.add("closeMobileMenu");
        document.getElementById("menu").classList.remove("openMobileMenu");
        menuSwitch='closed'
    }
}

/****** View Port ******/
function viewPort(cssID,part){

    /****** Viewport Vars ******/
    var el = document.getElementById(cssID);
    var window_h  = window.innerHeight;//Fenster Höhe
    var scrollTop = window.scrollY;
    var view_h    = el.offsetHeight;//HTML Element Höhe
    var clientRect = el.getBoundingClientRect();
    var offset = clientRect.top + scrollTop;
    var offsetStart   = offset+view_h;//Obere offset Höhe
    var scrollBottom = scrollTop+window_h;
    var view_w    = el.offsetWidth;//HTML Element Breite

    /****** Check if User is inside the viewport ******/
    if (scrollTop <= offsetStart && scrollBottom >= offset) {
        if(part=='parallax'){
            //saveImageDimensions(cssID);
            //netpet_parallax(cssID,window_h,scrollTop,scrollBottom,offset,offsetStart,view_h,view_w);
        };
        return true;
    }else{
        return false;
    }
}

/****** Load Page Analytics ******/
function loadPageAnalytics(){
    var analytics_var=getCookie("allow-analytics");
    if(analytics_var == "1"){
        //console.log("Google Analytcs wurde geladen.");
        const script = document.createElement('script');
        script.type = 'text/javascript';
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=G-0000000000';
        document.head.appendChild(script);
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);};
        gtag('js', new Date());
        gtag('config', 'G-0000000000');
    }
}

/****** Cookies ******/
function getCookie(cname) {
    var name = cname + "=";
    var ca = document.cookie.split(';');
    for(var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}
function setCookie(cname, cvalue, exdays) {
    var d = new Date();
    d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
    var expires = "expires="+d.toUTCString();
    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/;samesite=strict";
}

/****** DSGVO ******/
window.addEventListener('DOMContentLoaded', (event) => {
    //console.log('DOM fully loaded and parsed');
    setTimeout(dsgvo, 1500); //Cookie Banner deaktiviert da auskommentiert

    if(document.getElementById("accepet")){
        const dsgvoAccept = document.getElementById("accepet");
        dsgvoAccept.addEventListener("click", (event) => {
            dsgvo_accept();
        });
    }

    if(document.getElementById("denie")){
        const dsgvoDenie = document.getElementById("denie");
        dsgvoDenie.addEventListener("click", (event) => {
            dsgvo_denie();
        });
    }
    if(document.getElementById("openDsgvo")){
        const openDsgvo = document.getElementById("openDsgvo");
        openDsgvo.addEventListener("click", (event) => {
            open_dsgvo();
        });
    }

    function dsgvo(){
        var dsgvo = getCookie("dsgvo");
        if(dsgvo!="1"){
            document.getElementById("cookie-consent").style.display = "block";
        };
        loadPageAnalytics();
    }
    function dsgvo_accept(){
        setCookie("dsgvo", "1", 10000);
        setCookie("allow-analytics", "1", 10000);
        document.getElementById("cookie-consent").style.display = "none";
        loadPageAnalytics();
    }
    function dsgvo_denie(){
        setCookie("dsgvo", "1", 10000);
        setCookie("allow-analytics", "0", 10000);
        document.getElementById("cookie-consent").style.display = "none";
    }
    function open_dsgvo(){
        document.getElementById("cookie-consent").style.display = "block";
    }

});

/****** AJAX Login ******/
function ajaxLogin(job) {
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
        document.getElementById("loginbox").innerHTML = this.responseText;
        if (job == "reopen") document.getElementById("user-info").style.display = "block";
        /****** Login Info ******/
        var logoutButton = document.getElementById('logout-button');

        if ( JSON.stringify(logoutButton) != "null") {
            //alert(logoutButton.dataset.freshlogin);
            var freshlogin = logoutButton.dataset.freshlogin;
            var usrurl = logoutButton.dataset.usrurl;
            var haslogo = logoutButton.dataset.haslogo;
            var dynamicLink="dashboard";
            if(haslogo=="no")dynamicLink="einstellungen";

            if (freshlogin == 1){
                //window.open(usrurl, "_self");
                //alert("Login Info");
                var redir = document.getElementById("redir");
                redir.setAttribute("action", usrurl+"/"+dynamicLink);
                redir.submit();
            }
        }
        /****** Logout Info ******/
        var loginButton = document.getElementById('login-button');
        if ( JSON.stringify(loginButton) != "null" ) {
            var freshlogout = loginButton.dataset.freshlogout;
            var baseurl = loginButton.dataset.baseurl;
            if (freshlogout == 1){
                document.getElementById("loginbox").style.display = "none";
                var redir = document.getElementById("redir");
                redir.setAttribute("action", baseurl);
                redir.submit();
            }
        }
        /****** Logout Cache Fix ******/
        var loginbox = document.getElementById('loginbox');
        var loginbutton = document.getElementById('login-button');

        if ( JSON.stringify(status) != "null" && JSON.stringify(loginbutton) != "null" && JSON.stringify(loginButton) != "null" ) {
            var status = loginbox.dataset.status;
            var buttonstatus = loginbutton.dataset.buttonstatus;
            if(status=="private" && buttonstatus=="logedout"){
                var redir = document.getElementById("redir");
                redir.setAttribute("action", loginButton.dataset.baseurl);
                redir.submit();
            }
        }
        /****** Button Click Event ******/
        if(document.getElementById("login-button")){
            const loginbutton = document.getElementById("login-button");
            loginbutton.addEventListener("click", (event) => {
                openUserInfoBox();
            });
        }
        if(document.getElementById("xButton")){
            const xButton = document.getElementById("xButton");
            xButton.addEventListener("click", (event) => {
                openUserInfoBox();
            });
        }
        if(document.getElementById("loginSubmit")){
            const loginSubmit = document.getElementById("loginSubmit");
            loginSubmit.addEventListener("click", (event) => {
                ajaxLogin('send');
            });
        }
        if(document.getElementById("logout-button")){
            const logout_Button = document.getElementById("logout-button");
            logout_Button.addEventListener("click", (event) => {
                openUserInfoBox();
            });
        }
        if(document.getElementById("reopenLogin")){
            const reopenLogin = document.getElementById("reopenLogin");
            reopenLogin.addEventListener("click", (event) => {
                ajaxLogin('reopen');
            });
        }
        if(document.getElementById("password-forgotten-button")){
            const passwordForgottenButton = document.getElementById("password-forgotten-button");
            passwordForgottenButton.addEventListener("click", (event) => {
                ajaxConnect('popup','popupInner','popupPreloader','passwordForm','password.php','standard')
            });
        }
        //Prevent Form
        if(document.getElementById("loginForm"))document.getElementById("loginForm").addEventListener("submit", preventForm, true);
        if(document.getElementById("loginError"))document.getElementById("user-info").style.display = "block";
    };
    xhttp.open("POST", "/web/site/login.php", true);
    if(job=="send"){
        var formElement = document.forms.namedItem("loginForm");
        var form_data = new FormData(formElement); 
        xhttp.send(form_data);
    }else if(job=="open" || job=="reopen"){
        xhttp.send();
    }
};
//Prevent Form
var preventForm = function(event){
    event.preventDefault();
};
function openUserInfoBox(){
    var boxDisplay=document.getElementById("user-info").style.display;
    if(boxDisplay!="block"){
        document.getElementById("user-info").style.display = "block";
    }
    if(boxDisplay=="block"){
        document.getElementById("user-info").style.display = "none";
    }
}
function closePopup(){
    document.getElementById("popup").style.display = "none";
}
/****** Submenu ******/
function submenu(id,parentId,menuHeight){
    var el = document.getElementById(id);
    //console.log(el.offsetHeight);
    if(window.innerWidth >= mobileBreakpoint){
        if(el.style.opacity == 0){
            el.style.opacity="1";
            el.style.margin="0px";
            document.getElementById(id).classList.add("animate-sub-menu-in");
            document.getElementById(id).classList.remove("animate-sub-menu-out");
        }else{
            el.style.opacity=0;
            el.style.margin="0px";
            document.getElementById(id).classList.remove("animate-sub-menu-in");
            document.getElementById(id).classList.add("animate-sub-menu-out");
        }
    }else{
        if(el.style.opacity == 0){
            el.style.opacity="1";
            el.style.margin="25px 0 0 0px";
            document.getElementById(parentId).classList.add("highlightMenu");
            document.getElementById(parentId).classList.remove("unHighlightMenu");
            document.getElementById(id).classList.add("animate-sub-menu-in");
            document.getElementById(id).classList.remove("animate-sub-menu-out");
        }else{
            el.style.opacity="0";
            el.style.margin="0px";
            document.getElementById(parentId).classList.add("unHighlightMenu");
            document.getElementById(parentId).classList.remove("highlightMenu");
            document.getElementById(id).classList.remove("animate-sub-menu-in");
            document.getElementById(id).classList.add("animate-sub-menu-out");
        }
    }
}
window.addEventListener('DOMContentLoaded', (event) => {
    if(document.getElementById("main-infos")){
        const maininfos = document.getElementById("main-infos");
        maininfos.addEventListener("click", (event) => {
            submenu('sub-infos','main-infos','327px');
        });
    }
    if(document.querySelector(".sub-menu-item")){
        const submenuitem = document.querySelector(".sub-menu-item");
        submenuitem.addEventListener("click", (event) => {
            burger();
        });
    }
    if(document.getElementById('main-infos')){
        document.getElementById('main-infos').addEventListener('mouseleave', (evt) => {
            var el = document.getElementById("sub-infos");
            if(window.innerWidth >= mobileBreakpoint){
                el.style.opacity="0";
                document.getElementById("main-infos").style.backgroundColor = "none";
                if(document.getElementById("sub-infos"))document.getElementById("sub-infos").classList.remove("animate-sub-menu-in");
                if(document.getElementById("sub-infos"))document.getElementById("sub-infos").classList.add("animate-sub-menu-out");

            }
        });
    }
});

/****** AJAX Loader ******/
function ajaxConnect(cssidouter,cssidinner,cssidpreloader,cssidform,file,job,redirurl="") {
    if(document.getElementById(cssidpreloader))document.getElementById(cssidpreloader).style.display="block";
    if(document.getElementById(cssidouter))document.getElementById(cssidouter).style.display="block";
    const xhttp = new XMLHttpRequest();
    xhttp.open("POST", "/web/site/"+file, true);
    xhttp.onload = function() {
        document.getElementById(cssidpreloader).style.display="none";
        document.getElementById(cssidinner).innerHTML = this.responseText;
        if(document.getElementById("xButtonPopup")){
            const xButtonPopup = document.getElementById("xButtonPopup");
            xButtonPopup.addEventListener("click", (event) => {
                closePopup();
            });
        };
        if(document.getElementById("form-password-forgotten-submit-button")){
            const forgottenSubmitButton = document.getElementById("form-password-forgotten-submit-button");
            forgottenSubmitButton.addEventListener("click", (event) => {
                ajaxConnect('popup','popupInner','popupPreloader','passwordForm','password.php','serialize');
            });
        };
    };
    //Prevent Form
    if(document.getElementById("passwordForm"))document.getElementById("passwordForm").addEventListener("submit", preventForm, true);
    //Send
    if(job=="serialize"){
        var formElement = document.getElementById(cssidform);
        var form_data = new FormData(formElement);
        xhttp.send(form_data);
    }else if(job=="standard"){
        xhttp.send();
    }
}
/****** Smooth Scroll ******/
const links = document.querySelectorAll(".onepage a");
for (const link of links) {
    link.addEventListener("click", clickAnchor);
};
function clickAnchor(e) {
    e.preventDefault();
    var href = this.getAttribute("href");
    href = href.replace("/","");
    if(document.querySelector(href)){
        var elem = document.querySelector(href);
        var clientRect = elem.getBoundingClientRect();
        var offset = clientRect.top + window.scrollY;
        //console.log(href);
        scroll({
            top: offset,
            behavior: "smooth"
        });
    }else{
        window.location.href="/"+href;
    }
}
function scrollAnchor(cssId) {
    //if(document.getElementById(cssId))document.getElementById(cssId).preventDefault();
    if(document.getElementById(cssId)){
        var elem = document.getElementById(cssId);
        //console.log(elem);
        var clientRect = elem.getBoundingClientRect();
        var offset = clientRect.top + window.scrollY;
        //console.log(cssId);
        scroll({
            top: offset,
            behavior: "smooth"
        });
    }
}