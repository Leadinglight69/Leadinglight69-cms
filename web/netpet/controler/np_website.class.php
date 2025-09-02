<?php
/********************************************************************************
 * @File name: np_website.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (26.07.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_website extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "website";

    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();

        //Load Login Controller
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 1]]);
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);

        //Vars
        $this->job = $data["job"];

        //Call Methods
        switch ($this->job) {
            case "edit":
                self::viewInit('edit,editThanx,validationError,outer_sitemap,inner_sitemap',$this->prefix.'Edit.html');
                self::edit();
                break;
            case "customerEdit":
                self::viewInit('edit,editThanx,validationError',$this->prefix.'CustomerEdit.html');
                self::customerEdit();
                break;
            case "delete":
                self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->prefix."List.html");
                self::delete();
                break;
            case "customerList":
                self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->prefix."CustomerList.html");
                self::customerList();
                break;
            default:
                self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->prefix."List.html");
                self::list();
                break;
        }
        self::output(); //Load Login or Admin UI
    }

    private function viewInit($__parts="" , $__file="" ):void{
        //Load View Layer
        parent::mvc(["object" => $this->prefix."View", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/".$__file,
                "outer" => "view",
                "inner" => $__parts
            ]
        ]);
    }

    private function delete():void{
         /**********************
         * Job: Delete row
         **********************/
        //Vars
        $i=0;
        $myCount=0;
        $rowsNum = parent::variable(["name" => "websiteRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
        do {

            //Var
            $oPost = parent::variable(["name" => "delete".$i,"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["deleteRow"][$i]);

            //Delete
            if($oPost!="") :

                //Select database - explorer_files
                $aFileToDelete = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
                    "data" => [
                        "select" => "website.id, website.picture ",
                        "from" => "website ",
                        "join" => "",
                        "where" => "id='".$oPost."'",
                        "order" => "id DESC",
                        "limit" => 1
                    ]
                ]);
                $sFile=$aFileToDelete[0]["picture"];

                //Delete User Photo
                if(@$sFile!=""){
                    if(@file_exists($netpet->root."media/picture/".$sFile)){
                        //unlink($netpet->root."media/picture/".$sFile);
                    }
                }

                //Delete from database.
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "website",
                        "where" => "id='".$oPost."'"
                    ]
                ]);
                $myCount++;
            endif;
            $i++;
        } while($i<$rowsNum);

        //Delete template
        if($myCount==1){
            $counted=$myCount.' @@Webseite wurde gelöscht!';
        }else{
            $counted=$myCount.' @@Webseiten wurden gelöscht!';
        }
        $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "deleted",
                "content" => [
                    [
                        "replace" => "counted",
                        "content" => $counted
                    ]
                ]
            ]
        ]);
    }
    private function list():void{
         /**********************
         * Job: Show List
         **********************/
        //Var
        $reset = parent::variable(["name" => "reset","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["reset"]);
        $language = parent::variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);

        //Reset Filter
        if($reset==1){
            $rowsNum = parent::variable(["name" => "websiteRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],"50");
            $sSearchValue = parent::variable(["name" => "websiteSearch","default" => "","integer" => false,"session" => true,"cookie" => false],"");
            //$sSiteActive = parent::variable(["name" => "siteActive","default" => "","integer" => false,"session" => true,"cookie" => false],"");
            $sResponseCode = parent::variable(["name" => "siteActive","default" => "200","integer" => false,"session" => true,"cookie" => false],"");
        }else{
            $rowsNum = parent::variable(["name" => "websiteRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
            $sSearchValue = parent::variable(["name" => "websiteSearch","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteSearch"]);
            //$sSiteActive = parent::variable(["name" => "siteActive","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteActive"]);
            $sResponseCode = parent::variable(["name" => "siteActive","default" => "200","integer" => false,"session" => true,"cookie" => false],@$_POST["response_code"]);
        }

        //Search query for List Controller.
        $where = "";
        if($sSearchValue!="") $where = " and ((website.url LIKE '%".$sSearchValue."%') or (website.file LIKE '%".$sSearchValue."%'))";
        //if($sSiteActive!="") $where .= " and ((website.active = '".$sSiteActive."'))";
        if($sResponseCode!="") $where .= " and ((website.http_response_code = '".$sResponseCode."'))";

        //Load List Controller
        parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list",
            "construct" => [
                "select" => "website.id,website.lang,website.url,website.file,yesno.de AS 'isactive',template.file AS 'template',website.description,website.titel,website.picture,website.http_response_code,website.cache",
                "from" => "website",
                "join" => "LEFT JOIN yesno ON website.active = yesno.value LEFT JOIN template ON website.template = template.id ",
                "where" => "website.lang = '$language' ".$where,
                "extraUrlQuery" => "&job=",
                "sessionPrefix" => $this->prefix,
                "object" => $this->prefix."View",
                "outerList" => "outerList",
                "innerList" => "innerList",
                "sliderButton" => "sliderButton",
                "sliderButtonActive" => "sliderButtonActive",
                "sliderBack" => "sliderBack",
                "sliderNext" => "sliderNext",
                "searchForm" => "searchForm",
                "defaultSortDirection" => "down",
                "defaultColNum" => 2,
                "quantityRows" => $rowsNum,
                "quantityPages" => 10,
                "searchContent" => [
                    [
                        "replace" => "value",
                        "content" => $sSearchValue,
                        "properties" => ["snippetProps" => "","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form","snippetType" => "input","snippetFieldName" => "siteSearch"]
                    ],[
                        "replace" => "response_code",
                        "content" => $sResponseCode,
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "response_code",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "Egal, zeige alle&amp;empty@@200@@301@@404",
                            "snippetSeparator" => "@@",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "rows",
                        "content" => $rowsNum,
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "rowsNumSite",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "rows_num",
                            "snippetLanguage" => "default",
                            "snippetKnotName" => "value",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ]
                ],
                "tableContent" => [
                    ["replace" => "td1","databaseField" => "file"],
                    [
                        "replace" => "td2",
                        "databaseField" => "url"
                    ],
                    ["replace" => "td3","databaseField" => "template"],
                    ["replace" => "td4","databaseField" => "http_response_code"],
                    ["replace" => "td5","databaseField" => "url"],
                    ["replace" => "titel","databaseField" => "titel"],
                    ["replace" => "description","databaseField" => "description"],
                    [   "replace" => "picture",
                        "databaseField" => "picture",
                        "properties" => [
                            "snippetType" => "pictureUrl",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                        ]
                    ],
                    ["replace" => "cache","databaseField" => "cache"]
                ]
            ]
        ]);
        $this->HTML = parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list","method" => "output"]);
    }

    private function customerList():void{
        /**********************
         * Job: Show List
         **********************/
        //Var
        $reset = parent::variable(["name" => "reset","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["reset"]);
        $language = parent::variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);

        //Reset Filter
        if($reset==1){
            $rowsNum = parent::variable(["name" => "websiteRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],"50");
            $sSearchValue = parent::variable(["name" => "siteSearch","default" => "","integer" => false,"session" => true,"cookie" => false],"");
            //$sSiteActive = parent::variable(["name" => "siteActive","default" => "","integer" => false,"session" => true,"cookie" => false],"");
            $sResponseCode = parent::variable(["name" => "siteActive","default" => "","integer" => false,"session" => true,"cookie" => false],"");
        }else{
            $rowsNum = parent::variable(["name" => "websiteRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
            $sSearchValue = parent::variable(["name" => "siteSearch","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteSearch"]);
            //$sSiteActive = parent::variable(["name" => "siteActive","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteActive"]);
            $sResponseCode = parent::variable(["name" => "siteActive","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["response_code"]);
        }

        //Search query for List Controller.
        $where = "";
        if($sSearchValue!="") $where = " and ((website.url LIKE '%".$sSearchValue."%') or (website.file LIKE '%".$sSearchValue."%'))";
        $where .= " and (website.http_response_code = '200')";

        //Load List Controller
        parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list",
            "construct" => [
                "select" => "website.id,website.lang,website.url,website.file,yesno.de AS 'isactive',template.file AS 'template',website.description,website.titel,website.picture,website.http_response_code ",
                "from" => "website",
                "join" => "LEFT JOIN yesno ON website.active = yesno.value LEFT JOIN template ON website.template = template.id ",
                "where" => "website.lang = '$language' ".$where,
                "extraUrlQuery" => "",
                "sessionPrefix" => $this->prefix."Custom",
                "object" => $this->prefix."View",
                "outerList" => "outerList",
                "innerList" => "innerList",
                "sliderButton" => "sliderButton",
                "sliderButtonActive" => "sliderButtonActive",
                "sliderBack" => "sliderBack",
                "sliderNext" => "sliderNext",
                "searchForm" => "searchForm",
                "defaultSortDirection" => "down",
                "defaultColNum" => 1,
                "quantityRows" => $rowsNum,
                "quantityPages" => 10,
                "searchContent" => [
                    [
                        "replace" => "value",
                        "content" => $sSearchValue,
                        "properties" => ["snippetProps" => "","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form","snippetType" => "input","snippetFieldName" => "siteSearch"]
                    ],[
                        "replace" => "rows",
                        "content" => $rowsNum,
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "rowsNumSite",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "rows_num",
                            "snippetLanguage" => "default",
                            "snippetKnotName" => "value",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ]
                ],
                "tableContent" => [
                    [
                        "replace" => "td2",
                        "databaseField" => "url"
                    ],
                    ["replace" => "titel","databaseField" => "titel"],
                    ["replace" => "description","databaseField" => "description"],
                    [   "replace" => "picture",
                        "databaseField" => "picture",
                        "properties" => [
                            "snippetType" => "pictureUrl",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                        ]
                    ],
                ]
            ]
        ]);
        $this->HTML = parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list","method" => "output"]);
    }

    private function edit():void{
        /**********************
         * Job: Edit Data
         **********************/
        //Vars
        $id = parent::variable(["name" => "id","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["id"],@$_POST["id"]);
        $language = parent::variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);
        $lng="";
        if($language!="de")$lng=$language."/";
        //Load Edit Controller
        parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
            "construct" => [
                "object" => $this->prefix."View",
                "select" => "   website.id, 
                                website.template,
                                website.active,
                                website.lang,
                                website.url,
                                website.file,
                                website.titel,
                                website.keywords,
                                website.cache,
                                website.description,
                                website.http_response_code,
                                website.redirect,
                                website.cssid,
                                website.picture",

                "from" => "website",
                "join" => "",
                "where" => " website.id='".$id."'",
                "edit" => "edit",
                "thanks" => "editThanx",
                "involvedTables" => [
                    [
                        "saveToTable" => "website",
                        "dbPrimaryKey" => "website.id",
                        "id" => $id
                    ]
                ],
                "content" => [
                    [
                        "replace" => "id",
                        "mysqlField" => "id"
                    ],[
                        "replace" => "template",
                        "saveToTable" => "website",
                        "mysqlField" => "template",
                        "validate" => "string",
                        "properties" => [
                            "snippetFirstOptionText" => "@@Bitte wählen",
                            "snippetFirstOptionValue" => "",
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "template",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => "template",
                            "snippetLanguage" => "file",
                            "snippetKnotName" => "id",
                            "snippetWhere"=> "grid_template = 1",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "lang",
                        "saveToTable" => "website",
                        "mysqlField" => "lang",
                        "takeValue" => $language,
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "lang","snippetType" => "hidden","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "url",
                        "saveToTable" => "website",
                        "mysqlField" => "url",
                        "defaultValue" => "/".$lng,
                        "validate" => "",
                        "properties" => ["snippetFieldName" => "url","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "file",
                        "saveToTable" => "website",
                        "mysqlField" => "file",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "file","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "titel",
                        "saveToTable" => "website",
                        "mysqlField" => "titel",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "titel","snippetType" => "input","maxlength" => "60","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "keywords",
                        "saveToTable" => "website",
                        "mysqlField" => "keywords",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "keywords","snippetType" => "input","maxlength" => "250","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "redirect",
                        "saveToTable" => "website",
                        "mysqlField" => "redirect",
                        "properties" => ["snippetFieldName" => "redirect","snippetType" => "input","maxlength" => "60","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "description",
                        "saveToTable" => "website",
                        "mysqlField" => "description",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "textarea",
                            "snippetFieldName" => "description",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetRows" => "7",
                            "maxlength" => "170",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "picture",
                        "saveToTable" => "website",
                        "mysqlField" => "picture",
                        "validate" => "",
                        "properties" => [
                            "snippetFieldName" => "picture",
                            "snippetType" => "pictureupload",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetWidth" => "250",
                            "snippetCssId"=> "photo"
                        ]
                    ],[
                        "replace" => "http_response_code",
                        "saveToTable" => "website",
                        "mysqlField" => "http_response_code",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "http_response_code",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "Bitte wählen&amp;empty,@@200 OK&amp;200,301 Redirect&amp;301,404 Not Found&amp;404",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "cssid",
                        "saveToTable" => "website",
                        "mysqlField" => "cssid",
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "cssid",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "Optionen...&amp;empty,standard-header",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "cache",
                        "saveToTable" => "website",
                        "mysqlField" => "cache",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "cache",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "Optionen...&amp;empty,yes,no",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ]
                ]
            ]
        ]);
        $this->HTML=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
        $saved_now = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "saved_now"]);

        if($saved_now==true){
            //Create Source File if not exists
            $selected_data = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "selected_data"]);
            $filename = '../site/html/'.$selected_data["file"];
            if (!file_exists($filename)) {
                $myfile = fopen($filename, "w") or die("Unable to write file!");
                $txt = "<main>Hallo Welt!</main>";
                fwrite($myfile, $txt);
                fclose($myfile);

            }
            parent::mvc(["object" => "create_sitemap","class" => "netpet\core\\np_control_sitemap","method" => "create_sitemap"]);
        }
    }

    private function customerEdit():void{
        /**********************
         * Job: Edit Data
         **********************/
        //Vars
        $id = parent::variable(["name" => "id","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["id"],@$_POST["id"]);
        $language = parent::variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);
        $lng="";
        if($language!="de")$lng=$language."/";
        //Load Edit Controller
        parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
            "construct" => [
                "object" => $this->prefix."View",
                "select" => "   website.id, 
                                website.template,
                                website.active,
                                website.lang,
                                website.url,
                                website.file,
                                website.titel,
                                website.keywords,
                                website.description,
                                website.http_response_code,
                                website.redirect,
                                website.picture",

                "from" => "website",
                "join" => "",
                "where" => " website.id='".$id."'",
                "edit" => "edit",
                "thanks" => "editThanx",
                "involvedTables" => [
                    [
                        "saveToTable" => "website",
                        "dbPrimaryKey" => "website.id",
                        "id" => $id
                    ]
                ],
                "content" => [
                    [
                        "replace" => "id",
                        "mysqlField" => "id"
                    ],[
                        "replace" => "titel",
                        "saveToTable" => "website",
                        "mysqlField" => "titel",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "titel","snippetType" => "input","maxlength" => "60","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "keywords",
                        "saveToTable" => "website",
                        "mysqlField" => "keywords",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "keywords","snippetType" => "input","maxlength" => "250","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "redirect",
                        "saveToTable" => "website",
                        "mysqlField" => "redirect",
                        "properties" => ["snippetFieldName" => "redirect","snippetType" => "input","maxlength" => "60","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "description",
                        "saveToTable" => "website",
                        "mysqlField" => "description",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "textarea",
                            "snippetFieldName" => "description",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetRows" => "7",
                            "maxlength" => "160",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "picture",
                        "saveToTable" => "website",
                        "mysqlField" => "picture",
                        "validate" => "picture",
                        "properties" => [
                            "snippetFieldName" => "picture",
                            "snippetType" => "pictureupload",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetWidth" => "250",
                            "snippetCssId"=> "photo"
                        ]
                    ],[
                        "replace" => "lang",
                        "saveToTable" => "website",
                        "mysqlField" => "lang",
                        "takeValue" => $language,
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "lang","snippetType" => "hidden","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ]
                ]
            ]
        ]);
        $this->HTML=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
        $saved_now = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "saved_now"]);

        //Create Source File if not exists
        if($saved_now==true){
            $selected_data = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "selected_data"]);
            $filename = '../site/html/'.$selected_data["file"];
            if (!file_exists($filename)) {
                $myfile = fopen($filename, "w") or die("Unable to open file!");
                $txt = "<main>Hallo Welt!</main>";
                fwrite($myfile, $txt);
                fclose($myfile);

            }
        }
    }

    private function output($__data="" , $__value="" ):void{
        //Output View Layer
        $gitMode="show_button";
        if($this->gitMode == true)$gitMode="hide_button";
        parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "echo",
                "content" => [
                    [
                        "replace" => "content",
                        "content" => $this->HTML
                    ],[
                        "replace" => "domain",
                        "content" => $this->domain
                    ],[
                        "replace" => "gitMode",
                        "content" => $gitMode
                    ]
                ]
            ]
        ]);
    }
}