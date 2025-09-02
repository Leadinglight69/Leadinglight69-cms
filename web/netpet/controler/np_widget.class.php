<?php
/********************************************************************************
 * @File name: np_widget.php
 * @Description: Admin Section for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (26.07.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_widget extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "widget";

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
                self::viewInit('edit,editThanx,validationError,widget_template',$this->prefix.'Edit.html');
                self::edit();
                break;
            case "delete":
                self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->prefix."List.html");
                self::delete();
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

    private function list():void{
        /**********************
         * Job: Show List
         **********************/
        //Var
        $reset = parent::variable(["name" => "reset","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["reset"]);
        $language = parent::variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);

        //Reset Filter
        if($reset==1){
            $rowsNum = parent::variable(["name" => "widgetRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],"50");
            $sSearchValue = parent::variable(["name" => "widgetSearch","default" => "","integer" => false,"session" => true,"cookie" => false],"");
        }else{
            $rowsNum = parent::variable(["name" => "widgetRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
            $sSearchValue = parent::variable(["name" => "widgetSearch","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteSearch"]);
        }

        //Search query for List Controller.
        $where = "";
        if($sSearchValue!="") $where = " and ((widget.file LIKE '%".$sSearchValue."%') OR (widget.name LIKE '%".$sSearchValue."%') OR (widget.shortcode LIKE '%".$sSearchValue."%') OR (CONCAT('{', widget.shortcode, '}')  = '".$sSearchValue."'))";

        //Load List Controller
        parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list",
            "construct" => [
                "select" => "widget.id,widget.lang,widget.file,widget.shortcode,widget.name",
                "from" => "widget",
                "join" => "",
                "where" => "widget.id != 0 ".$where,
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
                    ["replace" => "td1","databaseField" => "file"],
                    ["replace" => "td2","databaseField" => "name"],
                    ["replace" => "td3","databaseField" => "shortcode"]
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

        //Load Edit Controller
        parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
            "construct" => [
                "object" => $this->prefix."View",
                "select" => "   widget.id, 
                                widget.lang,
                                widget.shortcode,
                                widget.name,
                                widget.sort,
                                widget.file",

                "from" => "widget",
                "join" => "",
                "where" => " widget.id='".$id."'",
                "edit" => "edit",
                "thanks" => "editThanx",
                "involvedTables" => [
                    [
                        "saveToTable" => "widget",
                        "dbPrimaryKey" => "widget.id",
                        "id" => $id
                    ]
                ],
                "content" => [
                    [
                        "replace" => "id",
                        "mysqlField" => "id"
                    ],[
                        "replace" => "lang",
                        "saveToTable" => "widget",
                        "mysqlField" => "lang",
                        "takeValue" => $language,
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "lang","snippetType" => "hidden","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "file",
                        "saveToTable" => "widget",
                        "mysqlField" => "file",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "file","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "shortcode",
                        "saveToTable" => "widget",
                        "mysqlField" => "shortcode",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "shortcode","snippetType" => "url_optimized_input","snippetCssClass" => "myInput","snippetCssId" => "url_optimizer","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "name",
                        "saveToTable" => "widget",
                        "mysqlField" => "name",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "name","snippetType" => "input","snippetCssClass" => "myInput","snippetCssId" => "","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "sort",
                        "saveToTable" => "widget",
                        "mysqlField" => "sort",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "sort",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "@@Bitte wählen&amp;empty,@@Position aufsteigend&amp;pasc,@@Position absteigend&amp;pdesc,@@Datum aufsteigend&amp;dasc,@@Datum absteigend&amp;ddesc",
                            "snippetTableName" => "sendto",
                            "snippetLanguage" => "name",
                            "snippetKnotName" => "value",
                            "snippetCssId" => "",
                            "snippetCssClass" => "dropdown w100",
                            "snippetProps" => ""
                        ]
                    ]
                ]
            ]
        ]);
        $this->HTML=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
        $saved_now = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "saved_now"]);

        //Create Source File if not exists
        if($saved_now==true){
            $selected_data = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "selected_data"]);
            $filename = '../site/widget/'.$selected_data["file"];

            if (!file_exists($filename)) {
                $myfile = fopen($filename, "w") or die("Unable to open file!");
                $txt = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "widget_template",
                        "content" => [
                            [
                                "replace" => "shortcode",
                                "content" => $selected_data["shortcode"]
                            ]
                        ]
                    ]
                ]);
                fwrite($myfile, $txt);
                fclose($myfile);
            }
        }
    }

    private function delete():void{
        /**********************
         * Job: Delete row
         **********************/

        //Vars
        $i=0;
        $myCount=0;
        $rowsNum = parent::variable(["name" => "widgetRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
        do {

            //Var
            $oPost = parent::variable(["name" => "delete".$i,"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["deleteRow"][$i]);

            //Delete
            if($oPost!="") :
                //Delete from database.
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "widget",
                        "where" => "id='".$oPost."'"
                    ]
                ]);
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "widget_content",
                        "where" => "knot='".$oPost."'"
                    ]
                ]);
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "widget_maker",
                        "where" => "knot='".$oPost."'"
                    ]
                ]);
                unlink("../site/widget/admin/".$oPost."Edit.html");
                unlink("../site/widget/admin/".$oPost."List.html");
                $myCount++;
            endif;
            $i++;
        } while($i<$rowsNum);

        //Delete Widget
        if($myCount==1){
            $counted=$myCount.' @@Widget wurde gelöscht!';
        }else{
            $counted=$myCount.' @@Widgets wurden gelöscht!';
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
                        "replace" => "gitMode",
                        "content" => $gitMode
                    ]
                ]
            ]
        ]);
    }
}