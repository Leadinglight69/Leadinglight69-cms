/****** Accordion ******/
function accordion(cssId){
    var openColse = document.getElementById(cssId).classList.contains("acc-up");
    var articleHeight = document.getElementById(cssId+"-height").offsetHeight;
    articleHeight = articleHeight + 50;
    if(window.innerWidth >= mobileBreakpoint){
        /************
         Desktop
         ************/
        var acc_articles = document.getElementsByClassName('acc_article');
        for(var i = 0; i < acc_articles.length; i++) {
            //console.log(acc_articles[i].id);
            document.getElementById(acc_articles[i].id).classList.add("acc-up");
            document.getElementById(acc_articles[i].id+"-arrow").classList.add("arrow-up");
            document.getElementById(acc_articles[i].id).style.removeProperty('max-height');
        };
    };
    if(openColse == true){
        document.getElementById(cssId).classList.remove("acc-up");
        document.getElementById(cssId+"-arrow").classList.remove("arrow-up");
        document.getElementById(cssId).style.setProperty('max-height', articleHeight + 'px');
    }else{
        document.getElementById(cssId).style.removeProperty('max-height');
        document.getElementById(cssId).classList.add("acc-up");
        document.getElementById(cssId+"-arrow").classList.add("arrow-up");
    };
};