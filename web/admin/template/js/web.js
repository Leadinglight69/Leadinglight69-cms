/****** DOM Ready ******/
//var main='website.php';
$(document).ready(function() {
    //if($('#main').length) loadAjax(main, '','#main');
    if($('#top').length) loadAjax('flushCache.php?flushCache=0','','#top');
    if($('#top').length) cacheInterval=setInterval(readCache, 5000);
    if($('#language').length) loadAjax('language.php','','#language');
    if($('#loginBox').length)$('#loginBox').fadeIn(500);
    if($('#wrapper').length){
        $(window).bind('beforeunload', function() {
            return 'Möchten Sie die Seite wirklich verlassen?';
        });
    }
});

/****** Cache Management ******/
function readCache(){
    if($('#top').length)loadAjax('flushCache.php?flushCache=0','','#top');
}
function flushCache(){
    clearInterval(cacheInterval);
    if($('#top').length)loadAjax('flushCache.php?flushCache=1','','#top');
    if($('#top').length) cacheInterval=setInterval(readCache, 5000);
}

/****** Ajax ******/
function loadAjax(link,job= "",ajaxTarget,formTarget= "",htmlData=true){
    var form_data = new FormData($(formTarget)[0]);
    //if(ajaxTarget=="#main")main=link;
    form_data.append("job", job);
    $(ajaxTarget+' .preloader').show();
    $.ajax({
        type : 'POST',
        url : link,
        dataType : 'html',
        cache: false,
        data: form_data,
        processData: false,
        contentType: false,
        beforeSubmit: function(a,f,o) {},
        success : function(data){
            if(htmlData==true)$(ajaxTarget+" .content").html(data).show();
            $(ajaxTarget+' .preloader').hide();
        },
        error : function(XMLHttpRequest, textStatus, errorThrown) {
            $(ajaxTarget+' .preloader').hide();
            alert("Server antwortet nicht.");
        }
    });
}

/****** List Functions ******/
function deleteRows(formName){
    var where_to= confirm("Möchten Sie die ausgewählten Datensätze wirklich löschen?");
    if (where_to== true){
        document.forms[formName].submit();
    }
}
var check=false;
function delCheck(formName) {
    if(check==true){
        check=false;
    }else{
        check=true;
    }
    for (var i = 0; i < document.forms[formName].elements['deleteRow[]'].length; i++){
        document.forms[formName].elements['deleteRow[]'][i].checked = check;
    }
    if(document.forms[formName].elements['deleteRow[]'].value != ''){
        document.forms[formName].elements['deleteRow[]'].checked = check;
    }
    check=false;
}
var checkSel=false;
function selectCheck(formName,fieldName) {
    console.log(checkSel);
    if(checkSel==true){
        checkSel=false;
    }else{
        checkSel=true;
    }
    for (var i = 0; i < document.forms[formName].elements[fieldName].length; i++){
        document.forms[formName].elements[fieldName][i].checked = checkSel;
    }
    if(document.forms[formName].elements[fieldName].value != ''){
        document.forms[formName].elements[fieldName].checked = checkSel;
    }
    checkSel=false;
}

/****** General Functions ******/
function reload(){
    eraseSidebar();
    loadAjax(main,ajaxJob,'#main');
}
function eraseSidebar(){
    $("#sidebar .content").html("");
    $("#sidebar").hide();
    $(".item3").addClass("itemSpan");
}
function setSidebar(){
    $("#sidebar").show();
    $(".item3").removeClass("itemSpan");
}

/****** IDE Save Shortcut ******/
var keydownSave = function(e) {
    var gitmode = document.getElementById("wrapper").dataset.gitmode;
    if ((window.navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)  && e.keyCode == 83  && gitmode=="gitModeTrueFalse") {
        console.log("Speichern");
        e.preventDefault();
        var forms = document.getElementsByName("IDE");
        for (i=0; i< forms.length; i++){
            console.log("Formular "+i+" gespeichert!");
            document.getElementsByName("IDE")[i].submit();
        }
    }
};
window.document.addEventListener("keydown",keydownSave,false);

//Prevent Enter Key to Save Forms
window.addEventListener('keydown', function(e) {
    if (e.keyIdentifier == 'U+000A' || e.keyIdentifier == 'Enter' || e.keyCode == 13) {
        if (e.target.nodeName == 'INPUT' && e.target.type == 'text') {
            e.preventDefault();
            console.log("Prevent Enter Key to Save Forms");
            return false;
        }
    }
}, true);