<?php
/********************************************************************************
 * @File name: np_index.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (16.08.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_index extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "index";
    private $aWebsiteData = array();
    private $page;
    private $template;
    //private $cssCacheFix;
    //private $jsCacheFix;
    private $widgetFromQuery = false;
    private $imgFromQuery = false;
    private $outputArray = array();
    public  $activeMenu;
    private $partnerLogo;
    private $partnerName;
    private $partnerUrl;
    private $new_password_msg="";
    private $url="";
    public $cache;
    public $nonce;
    public $csp;
    public $cspName;

    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();
    }
    public function setPassword():string{
        $hash = parent::variable(array("name" => "hash", "default" => "", "integer" => false, "session" => false, "cookie" => false, "urlSecure" => true), @$_GET['h']);
        if($hash!=""){
            $aPassword = parent::mvc(["object" => "pwdDatabase", "class" => "netpet\model\\np_database", "method" => "select",
                "data" => [
                    "select" => "user_id,new_password,email,id",
                    "from" => "passwords",
                    "join" => "",
                    "where" => "hash ='".$hash."'",
                    "order" => "",
                    "limit" => "1"
                ]
            ]);
            if(@$aPassword[0]["user_id"]>1){
                $aSetUser = parent::mvc(["object" => "pwdDatabase", "class" => "netpet\model\\np_database", "method" => "select",
                    "data" => [
                        "select" => "id,email",
                        "from" => "user",
                        "join" => "",
                        "where" => "id = ".$aPassword[0]["user_id"],
                        "order" => "",
                        "limit" => "1"
                    ]
                ]);
                if($aSetUser[0]["id"]>1){
                    $newPassword = md5( $aPassword[0]["new_password"] . "_" . strtolower(trim($aSetUser[0]["email"] ?? '')) . $this->salt) ;
                    //echo "SET PASS: ".$newPassword;
                    parent::mvc(["object" => "pwdDatabase","class" => "netpet\model\\np_database", "method" => "save",
                        "data" => [
                            "to" => "user",
                            "where" => "id = ".$aSetUser[0]["id"],
                            "data" => [
                                ["tableField"=>"password","value" => $newPassword]
                            ]
                        ]
                    ]);
                    parent::mvc(["object" => "pwdDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                        "data" => [
                            "from" => "passwords",
                            "where" => "id= ".$aPassword[0]["id"]
                        ]
                    ]);
                    //Load Footer
                    parent::mvc(["object" => $this->prefix."NewPassword", "class" => "netpet\core\\np_view",
                        "construct" => [
                            "file" => "template/new_password_msg.html",
                            "outer" => "index",
                            "inner" => "base"
                        ]
                    ]);
                    $this->new_password_msg = parent::mvc(["object" => $this->prefix."NewPassword","class" => "netpet\core\\np_view","method" => "template",
                        "data" => [
                            "inner" => "base",
                            "content" => ""
                        ]
                    ]);
                }
            }
        }
        return $this->new_password_msg;
    }
    public function initWebsite($__parts="" , $__file="" ):string
    {

        //Vars
        $REQUESTURI = parent::variable(array("name" => "requesturi", "default" => "", "integer" => false, "session" => false, "cookie" => false, "urlSecure" => true), $_SERVER['REQUEST_URI']);
        $REQUESTURI = urldecode($REQUESTURI);
        $lastChar = substr($REQUESTURI, -1, 1);
        if ($lastChar == "/") {
            $slashAtEnd = $REQUESTURI;
            $noSlashAtEnd = substr($REQUESTURI, 0, -1);
        } else {
            $slashAtEnd = $REQUESTURI . "/";
            $noSlashAtEnd = $REQUESTURI;
        }
        $this->activeMenu = $noSlashAtEnd;

        //Load Login Controller
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 2]]);
        $userData=parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "userData"]);

        //Search for Partner URL
        $extractUserUrl=explode("/",$noSlashAtEnd);
        $isPartnerUrl=false;
        if(isset($extractUserUrl[1])){
            $url = parent::mvc(["object" => "myUserDatabase", "class" => "netpet\model\\np_database", "method" => "select",
                "data" => [
                    "select" => "user.id,
                                 user.photo,
                                 user.company,
                                 user.url,
                                 user.url",
                    "from" => "user",
                    "join" => "",
                    "where" => "user.url = '" . $extractUserUrl[1]."'",
                    "order" => "user.id ASC",
                    "limit" => 1
                ]
            ]);
            if(count($url)>0){
                $isPartnerUrl=true;
            }
        }

        //Exclude Page "partnerbereich"
        if(@$extractUserUrl[1]=="partnerbereich"){
            $slashAtEnd = "/notavailable/";
            $noSlashAtEnd = "/notavailable";
        }

        //URL Exception if Partner go to Page "partnerbereich"
        $this->partnerLogo="default.jpg";
        if($isPartnerUrl==true){
            $slashAtEnd = "/partnerbereich/";
            $noSlashAtEnd = "/partnerbereich";
            $this->partnerLogo=$url[0]["photo"];
            $this->partnerName = @$url[0]["company"];
            $this->partnerUrl = $this->domain."/".$url[0]["url"];
        }


        //Partner Menu
        if(@$userData[0]["url"] == @$extractUserUrl[1] && @$extractUserUrl[2]!="" && @$userData[0]["userID"]>0){
            $this->cacheHtml == false;
            $slashAtEnd = "/partnerbereich/".@$extractUserUrl[2]."/";
            $noSlashAtEnd = "/partnerbereich/".@$extractUserUrl[2];
            $this->activeMenu = $noSlashAtEnd;
        }

        //Get Website Data
        $this->aWebsiteData = parent::mvc(["object" => "myListDatabase", "class" => "netpet\model\\np_database", "method" => "select",
            "data" => [
                "select" => "website.id,
                             website.titel,
                             website.lang,
                             website.url,
                             website.redirect,
                             website.description,
                             website.picture,
                             website.keywords,
                             website.cache,
                             website.cssid,
                             website.http_response_code,
                             website.redirect,
                             website.file,
                             website.css_chain,
                             website.js_chain,
                             template.file AS 'template_file'",
                "from" => "website",
                "join" => "LEFT JOIN template ON template.id = website.template",
                "where" => "website.url = '" . $slashAtEnd . "' OR website.url = '" . $noSlashAtEnd . "'",
                "order" => "website.id ASC",
                "limit" => 1
            ]
        ]);
        $this->cache = @$this->aWebsiteData[0]["cache"];

        //CSP
        $this->nonce = substr(str_shuffle(str_repeat("0123456789abcdefghijklmnopqrstuvwxyz", 5)), 0, 10);
        $this->cspName="Content-Security-Policy: ";
$this->csp="object-src 'none';
default-src 'self' 'strict-dynamic' https://www.googletagmanager.com https://www.google-analytics.com;
script-src-elem 'nonce-".$this->nonce."' 'self' 'unsafe-inline' https://www.googletagmanager.com https://www.google-analytics.com;
connect-src 'self' https://www.googletagmanager.com https://www.google-analytics.com;style-src 'nonce-".$this->nonce."' 'self' 'unsafe-inline';
font-src 'self';
base-uri 'self';
manifest-src 'self';
img-src 'self';";
        $this->csp=str_replace("\n"," ",$this->csp);

        if (@$this->aWebsiteData[0]["http_response_code"] == "301") {
            //301 Redirect
            if ($this->aWebsiteData[0]["redirect"] == "") {
                $redirect = $this->domain;
            } else {
                $redirect = $this->aWebsiteData[0]["redirect"];
            }
            echo $redirect;
            http_response_code(301);
            header("HTTP/1.1 301 Moved Permanently");
            header("Location:" . $redirect);
            exit;
        } else if (count(@$this->aWebsiteData) == 0) {
            //Error 404
            $this->aWebsiteData = parent::mvc(["object" => "myListDatabase", "class" => "netpet\model\\np_database", "method" => "select",
                "data" => [
                    "select" => "website.id,
                                 website.titel,
                                 website.lang,
                                 website.url,
                                 website.description,
                                 website.picture,
                                 website.keywords,
                                 website.cssid,
                                 website.http_response_code,
                                 website.redirect,
                                 website.file,
                                 website.css_chain,
                                 website.js_chain,
                                 template.file AS 'template_file'",
                    "from" => "website",
                    "join" => "LEFT JOIN template ON template.id = website.template",
                    "where" => "website.http_response_code = '404'",
                    "order" => "website.id ASC",
                    "limit" => 1
                ]
            ]);
            http_response_code(404);
            //header($this->cspName.$this->csp);
            $this->page = $this->aWebsiteData[0]["file"];
            $this->template = $this->aWebsiteData[0]["template_file"];

        } else {
            //header($this->cspName.$this->csp);
            header('Expires: '.gmdate('D, d M Y H:i:s \G\M\T', (time() + (60 * 60)*3))); // 3 Hours
            $this->page = $this->aWebsiteData[0]["file"];
            $this->template = $this->aWebsiteData[0]["template_file"];
            $this->url = $this->aWebsiteData[0]["url"];
        }

        //Get Cache
        $cachedPage = "";
        if ($this->cacheHtml == true && self::cache_status()=="yes") {
            $cachedPage = parent::mvc(["object" => "Cache", "class" => "netpet\core\\np_control_cache", "method" => "get_page",
                "data" => [
                    "id" => $this->aWebsiteData[0]["id"]
                ]
            ]);
        }
        if($this->activeMenu=="")$this->activeMenu="/home";
        $cachedPage = str_replace(array("{nonce}","{".$this->activeMenu."}","{setPasswordMsg}","{CSP}"),array($this->nonce,"active",self::setPassword(),$this->csp),$cachedPage);
        return $cachedPage;
    }
    public function activeMenu():string{
        return $this->activeMenu;
    }
    public function cache_status():string{
        if(@$this->cache=="")$this->cache = "yes";
        return $this->cache;
    }
    public function viewInit():void{
        //Load View Layer
        parent::mvc(["object" => $this->prefix."View", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/".$this->template,
                "outer" => "index",
                "inner" => "base"
            ]
        ]);

        //Load Footer
        parent::mvc(["object" => $this->prefix."Footer", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/footer.html",
                "outer" => "index",
                "inner" => "base"
            ]
        ]);
    }

    public function metaInit():void{
        // Get CSS File Contents
        $aCss = explode("####","global.css####".$this->aWebsiteData[0]["css_chain"] ?? '');
        $selected_css = "";
        for($c=0;$c<count($aCss);$c++){
            $filename = 'css/'.$aCss[$c];
            if($aCss[$c] && file_exists($filename)){
                $selected_css .= "\n/*".$aCss[$c]."*/\n";
                if($this->developerModus==false){
                    //Min CSS Modus
                    $selected_css_tmp = file_get_contents($filename);
                    $selected_css_tmp=str_replace(array("\n\r","\n","\r"),array(" "," "," ",),$selected_css_tmp);
                    $selected_css_tmp = preg_replace('!/\*.*?\*/!s', '', $selected_css_tmp);
                    $selected_css_tmp = preg_replace('/\n\s*\n/', "\n", $selected_css_tmp);
                    $selected_css_tmp = preg_replace("/\s+/", ' ', $selected_css_tmp);
                    $selected_css_tmp = preg_replace("/\t+/", ' ', $selected_css_tmp);
                    $selected_css .= trim( $selected_css_tmp)."\n";
                }else{
                    //Developer Modus
                    $selected_css .= file_get_contents($filename)."\n";
                }
            }
        }

        // Get JS File Contents
        $aJs = explode("####","global.js####".$this->aWebsiteData[0]["js_chain"] ?? '');
        $selected_js = "";
        for($j=0;$j<count($aJs);$j++){
            $filename = 'js/'.$aJs[$j];
            if($aJs[$j] && file_exists($filename)){
                $selected_js .= "\n/*".$aJs[$j]."*/\n";
                if($this->pseudoMinJs==true){
                    //Pseudo Min Js Mode
                    if($this->developerModus==false){
                        $uglifyJs = parent::mvc(["object" => "uglifyJS", "class" => "netpet\model\\np_uglifyjs","method" => "js",
                            "data" => [
                                "input_file" => $filename
                            ]
                        ]);
                        $uglifyJs .= "\n";
                        $selected_js .= $uglifyJs;
                    }else{
                        //Developer Modus
                        $selected_js .= file_get_contents($filename)."\n";
                    }
                }else{
                    //Physical Min Js File
                    $min_js_file=str_replace(".js",".min.js",$filename);
                    if($this->developerModus==false && file_exists($min_js_file))$filename=$min_js_file;//Developer Modus
                    $selected_js .= file_get_contents($filename)."\n";
                }
            }
        }

        //Load Page Content
        $page = file_get_contents("html/".$this->page);

        //Load External Form Controller
        $form="";
        if($this->url="/kontakt"){
            $form=parent::mvc(["object" => "Form","class" => "netpet\controler\\np_form", "method" => "output"]);
        }

        $footer = parent::mvc(["object" => $this->prefix."Footer","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "base",
                "content" => [
                    [
                        "replace" => "base",
                        "content" => $this->domain.$this->defaultRootDir
                    ]
                ]
            ]
        ]);

        $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "base",
                "content" => [
                    [
                        "replace" => "title",
                        "content" => $this->aWebsiteData[0]["titel"]
                    ],[
                        "replace" => "cssid",
                        "content" => $this->aWebsiteData[0]["cssid"]
                    ],[
                        "replace" => "keywords",
                        "content" => $this->aWebsiteData[0]["keywords"]
                    ],[
                        "replace" => "description",
                        "content" => $this->aWebsiteData[0]["description"]
                    ],[
                        "replace" => "indexed",
                        "content" => "INDEX, FOLLOW"
                    ],[
                        "replace" => "url",
                        "content" => $this->aWebsiteData[0]["url"]
                    ],[
                        "replace" => "meta_image",
                        "content" => $this->aWebsiteData[0]["picture"],
                        "properties" => [
                            "snippetType" => "pictureUrl",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                        ]
                    ]/*,[
                        "replace" => "cssVersion",
                        "content" => $this->cssCacheFix
                    ],[
                        "replace" => "jsVersion",
                        "content" => $this->jsCacheFix
                    ]*/,[
                        "replace" => "website",
                        "content" => $page
                    ],[
                        "replace" => "np_form",
                        "content" => $form
                    ],[
                        "replace" => "domain",
                        "content" => $this->domain
                    ],[
                        "replace" => "base",
                        "content" => $this->domain.$this->defaultRootDir
                    ],[
                        "replace" => "selected.js",
                        "content" => $selected_js
                    ],[
                        "replace" => "selected.css",
                        "content" => $selected_css
                    ],[
                        "replace" => "footer",
                        "content" => $footer
                    ],[
                        "replace" => "partnerName",
                        "content" => $this->partnerName
                    ],[
                        "replace" => "partnerUrl",
                        "content" => $this->partnerUrl
                    ],[
                        "replace" => "partnerlogo",
                        "content" => $this->partnerLogo,
                        "properties" => [
                            "snippetType" => "pictureUrl",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                        ]
                    ],
                ]
            ]
        ]);
    }

    private function makeSqlQueries():void
    {
        $htmlFirstArray = explode("{",$this->HTML ?? '') ;
        $prevValue="";
        for($i=1;$i < count($htmlFirstArray);$i++){
            $htmlName = $htmlFirstArray[$i];
            $htmlNameArray = explode("}",$htmlName ?? '') ;
            if($htmlNameArray[0]!="mb" && $htmlNameArray[0]!="seconds"){

                //Get Var Type
                $aVarType=explode("-",$htmlNameArray[0]);

                if($aVarType[0]=="widget"){
                    if($this->widgetFromQuery!="") $this->widgetFromQuery .= "OR ";
                    $this->widgetFromQuery .= "CONCAT('widget-',widget.shortcode) = '".$htmlNameArray[0]."' ";
                }

                if($aVarType[0]=="img"){
                    $value = str_replace("img-a-","",$htmlNameArray[0] ?? '');
                    $value = str_replace("img-b-","",$value ?? '');
                    $value = str_replace("img-c-","",$value ?? '');
                    $value = str_replace("img-d-","",$value ?? '');
                    $value = str_replace("img-e-","",$value ?? '');
                    $value = str_replace("img-f-","",$value ?? '');
                    $value = str_replace("img-g-","",$value ?? '');

                    if($prevValue!=$value){
                        if($this->imgFromQuery!="") $this->imgFromQuery .= "OR ";
                        $this->imgFromQuery .= "img.id = '".$value."' ";
                        $prevValue = $value;
                    }
                }
            }
        }
    }

    private function insertWidgets():void
    {
        if($this->widgetFromQuery){
            $usedWidgets = parent::mvc(["object" => "myListDatabase","class" => "netpet\model\\np_database","method" => "select",
                "data" => [
                    "select" => "    widget.id,
                                     widget.file,
                                     widget.shortcode",
                    "from" => "widget",
                    "join" => "",
                    "where" => $this->widgetFromQuery,
                    "order" => "widget.id ASC",
                    "limit" => ""
                ]
            ]);

            //Render Statements
            for($i=0;$i < count($usedWidgets);$i++) {
                $getWidget = parent::mvc(["object" => "getWidget".$usedWidgets[$i]["id"],"class" => "netpet\model\\np_get_widget","method" => "render_html", "data" => ["id" => $usedWidgets[$i]["id"]]]);
                $this->outputArray[] = [
                    "replace" => "widget-".$usedWidgets[$i]["shortcode"],
                    "content" => $getWidget
                ];
            }
        }
    }

    private function insertImages():void
    {
        if($this->imgFromQuery){
            $usedImages = parent::mvc(["object" => "myListDatabase","class" => "netpet\model\\np_database","method" => "select",
                "data" => [
                    "select" => "    img.id,
                                 img.picture",
                    "from" => "img",
                    "join" => "",
                    "where" => $this->imgFromQuery,
                    "order" => "img.id ASC",
                    "limit" => ""
                ]
            ]);

            //Render Statements
            for($i=0;$i < count($usedImages);$i++) {
                $imgHTML = $usedImages[$i]["picture"];
                $this->outputArray[] = [
                    "replace" => "img-a-".$usedImages[$i]["id"],
                    "content" => $imgHTML,
                    "properties" => [
                        "snippetType" => "pictureUrl",
                        "snippetClass" => "netpet\snippets\\np_snippet_form",
                    ]
                ];
                $this->outputArray[] = [
                    "replace" => "img-b-".$usedImages[$i]["id"],
                    "content" => $imgHTML,
                    "properties" => [
                        "snippetType" => "pictureUrl",
                        "snippetClass" => "netpet\snippets\\np_snippet_form",
                    ]
                ];
                $this->outputArray[] = [
                    "replace" => "img-c-".$usedImages[$i]["id"],
                    "content" => $imgHTML,
                    "properties" => [
                        "snippetType" => "pictureUrl",
                        "snippetClass" => "netpet\snippets\\np_snippet_form",
                    ]
                ];
                $this->outputArray[] = [
                    "replace" => "img-d-".$usedImages[$i]["id"],
                    "content" => $imgHTML,
                    "properties" => [
                        "snippetType" => "pictureUrl",
                        "snippetClass" => "netpet\snippets\\np_snippet_form",
                    ]
                ];
                $this->outputArray[] = [
                    "replace" => "img-e-".$usedImages[$i]["id"],
                    "content" => $imgHTML,
                    "properties" => [
                        "snippetType" => "pictureUrl",
                        "snippetClass" => "netpet\snippets\\np_snippet_form",
                    ]
                ];
                $this->outputArray[] = [
                    "replace" => "img-f-".$usedImages[$i]["id"],
                    "content" => $imgHTML,
                    "properties" => [
                        "snippetType" => "pictureUrl",
                        "snippetClass" => "netpet\snippets\\np_snippet_form",
                    ]
                ];
                $this->outputArray[] = [
                    "replace" => "img-g-".$usedImages[$i]["id"],
                    "content" => $imgHTML,
                    "properties" => [
                        "snippetType" => "pictureUrl",
                        "snippetClass" => "netpet\snippets\\np_snippet_form",
                    ]
                ];
            }
        }

    }

    public function output($__data="" , $__value="" ):string{

        //Render Statement for HTML Part
        $this->outputArray[] = [
            "replace" => "content",
            "content" => $this->HTML
        ];

        //Create SQL-From Statement for Widgets and Images
        $this->makeSqlQueries();

        //Insert Widget
        self::insertWidgets();

        //Insert Images
        self::insertImages();

        //Output View Layer
        $HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "return",
                "content" => $this->outputArray
            ]
        ]);

        //Write Cache
        if($this->cacheHtml == true && self::cache_status()=="yes") {
            parent::mvc(["object" => "Cache", "class" => "netpet\core\\np_control_cache", "method" => "save_page",
                "data" => [
                    "id" => $this->aWebsiteData[0]["id"],
                    "page" => $HTML
                ]
            ]);
        }
        if($this->activeMenu=="")$this->activeMenu="/home";
        $HTML = str_replace(array("{nonce}","{".$this->activeMenu."}","{setPasswordMsg}","{CSP}"),array($this->nonce,"active",self::setPassword(),$this->csp),$HTML);
        return $HTML;

    }
}