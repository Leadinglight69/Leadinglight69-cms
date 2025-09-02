<?php
/********************************************************************************
 * @File name: np_template.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (26.07.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_template extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "template";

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
                self::viewInit('edit,editThanx,validationError,template',$this->prefix.'Edit.html');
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
            $rowsNum = parent::variable(["name" => "templateRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],"50");
            $sSearchValue = parent::variable(["name" => "templateSearch","default" => "","integer" => false,"session" => true,"cookie" => false],"");
        }else{
            $rowsNum = parent::variable(["name" => "templateRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
            $sSearchValue = parent::variable(["name" => "templateSearch","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteSearch"]);
        }

        //Search query for List Controller.
        $where = "";
        if($sSearchValue!="") $where = " and ((template.file LIKE '%".$sSearchValue."%'))";

        //Load List Controller
        parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list",
            "construct" => [
                "select" => "template.id,template.lang,template.file",
                "from" => "template",
                "join" => "",
                "where" => "template.lang = '$language' ".$where,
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
                    ["replace" => "td1","databaseField" => "file"]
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
                "select" => "   template.id, 
                                template.lang,
                                template.file,
                                template.grid_template",

                "from" => "template",
                "join" => "",
                "where" => " template.id='".$id."'",
                "edit" => "edit",
                "thanks" => "editThanx",
                "involvedTables" => [
                    [
                        "saveToTable" => "template",
                        "dbPrimaryKey" => "template.id",
                        "id" => $id
                    ]
                ],
                "content" => [
                    [
                        "replace" => "id",
                        "mysqlField" => "id"
                    ],[
                        "replace" => "lang",
                        "saveToTable" => "template",
                        "mysqlField" => "lang",
                        "takeValue" => $language,
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "lang","snippetType" => "hidden","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "file",
                        "saveToTable" => "template",
                        "mysqlField" => "file",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "file","snippetType" => "input","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "grid_template",
                        "saveToTable" => "template",
                        "mysqlField" => "grid_template",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "grid_template",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "Bitte wählen&amp;empty,@@Website Template&amp;1,Standard Template&amp;0",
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

        //Create Source File if not exists
        if($saved_now==true){
            $selected_data = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "selected_data"]);
            $filename = '../site/template/'.$selected_data["file"];

            if (!file_exists($filename)) {
                $myfile = fopen($filename, "w") or die("Unable to open file!");
                $txt = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "template",
                        "content" => ""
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
        $rowsNum = parent::variable(["name" => "templateRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);

        do {

            //Var
            $oPost = parent::variable(["name" => "delete".$i,"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["deleteRow"][$i]);

            //Delete
            if($oPost!="") :
                //Delete from database.
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "template",
                        "where" => "id='".$oPost."'"
                    ]
                ]);
                $myCount++;
            endif;
            $i++;
        } while($i<$rowsNum);

        //Delete template
        if($myCount==1){
            $counted=$myCount.' @@Vorlage wurde gelöscht!';
        }else{
            $counted=$myCount.' @@Vorlagen wurden gelöscht!';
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