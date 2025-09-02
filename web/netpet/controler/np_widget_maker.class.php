<?php
/********************************************************************************
 * @File name: np_widget_maker.php
 * @Description: Admin Section for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (17.08.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_widget_maker extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "widgetMaker";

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
                self::viewInit('edit,editThanx,validationError',$this->prefix.'Edit.html');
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
        $knot = parent::variable(["name" => "knot","default" => "","integer" => true,"session" => true,"cookie" => false],@$_GET["knot"],@$_POST["knot"]);
        $language = parent::variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);

        //Reset Filter
        if($reset==1){
            $rowsNum = parent::variable(["name" => "widgetMakerRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],"50");
            $sSearchValue = parent::variable(["name" => "widgetMakerSearch","default" => "","integer" => false,"session" => true,"cookie" => false],"");
        }else{
            $rowsNum = parent::variable(["name" => "widgetMakerRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
            $sSearchValue = parent::variable(["name" => "widgetMakerSearch","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteSearch"]);
        }

        //Load List Controller
        parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list",
            "construct" => [
                "select" => "widget_maker.id,widget_maker.knot,widget_maker.field_type_backend,widget_maker.field_type_frontend,widget_maker.list_type_backend,widget_maker.title,widget_maker.position,widget_maker.shortcode,widget_maker.db_field",
                "from" => "widget_maker",
                "join" => "",
                "where" => "widget_maker.knot = ".$knot,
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
                "defaultColNum" => 3,
                "quantityRows" => $rowsNum,
                "quantityPages" => 10,
                "searchContent" => [],
                "tableContent" => [
                    ["replace" => "td1","databaseField" => "title"],
                    ["replace" => "td2","databaseField" => "shortcode"],
                    ["replace" => "td3","databaseField" => "position"],
                    ["replace" => "td4","databaseField" => "db_field"],

                ]
            ]
        ]);
        $this->HTML = parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list","method" => "output"]);
        $this->HTML= str_replace("{knot}",$knot,$this->HTML ?? '');

        //Get Data from Widget Maker Data
        $selected_data = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "widget_maker.id,widget_maker.knot,widget_maker.field_type_backend,widget_maker.field_type_frontend,widget_maker.list_type_backend,widget_maker.title,widget_maker.position,widget_maker.shortcode,widget_maker.db_field",
                "from" => "widget_maker",
                "join" => "",
                "where" => "widget_maker.knot = $knot ",
                "order" => "position ASC",
                "limit" => ""
            ]
        ]);

        //Write HTML List File and Edit File
        $listeHTML = file_get_contents('template/widgetContentList.html');
        $editHTML = file_get_contents('template/widgetContentEdit.html');
        $th="";
        $td="";
        $fields="";
        for($i=0;$i<count($selected_data);$i++){
            if($selected_data[$i]["list_type_backend"]>0){
                $th .= "<th>".$selected_data[$i]["title"]."</th>";
                $td .= "<td>{td".($i+1)."}</td>";
            }
            $fields .= '<div class="formField" ><label>'.$selected_data[$i]["title"].'</label>{'.$selected_data[$i]["db_field"].'}</div>
    ';
        }
        $th .= "<th style='width:5%'>@@Sortierung</th>";
        $td .= "<td style='text-align:center'>{sorting}</td>";
        $th .= "<th style='width:5%'>@@Ausgeblendet</th>";
        $td .= "<td style='text-align:center'>{hidden}</td>";
        $fields .= '<div class="formField" ><label>@@Sortierung*:</label>{sorting}</div>';
        $fields .= '<div class="formField" ><label>@@Ausgeblendet:</label>{hidden}</div>';

        $listeHTML = str_replace("{thCols}",$th,$listeHTML ?? '');
        $listeHTML = str_replace("{tdCols}",$td,$listeHTML ?? '');
        $myList = fopen("../site/widget/admin/".$knot."List.html", "w") or die("Unable to open file!");
        fwrite($myList, $listeHTML);
        fclose($myList);

        $editHTML = str_replace("{fields}",$fields,$editHTML ?? '');
        $myEdit = fopen("../site/widget/admin/".$knot."Edit.html", "w") or die("Unable to open file!");
        fwrite($myEdit, $editHTML);
        fclose($myEdit);

    }

    private function edit():void{
        /**********************
         * Job: Edit Data
         **********************/
        //Vars
        $id = parent::variable(["name" => "id","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["id"],@$_POST["id"]);
        $knot = parent::variable(["name" => "knot","default" => "","integer" => true,"session" => true,"cookie" => false],@$_GET["knot"],@$_POST["knot"]);
        $language = parent::variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);

        //Load Edit Controller
        parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
            "construct" => [
                "object" => $this->prefix."View",
                "select" => "   widget_maker.id,
                                widget_maker.knot,
                                widget_maker.field_type_backend,
                                widget_maker.field_type_frontend,
                                widget_maker.list_type_backend,
                                widget_maker.title,
                                widget_maker.position,
                                widget_maker.shortcode,
                                widget_maker.db_field,
                                widget_maker.required",

                "from" => "widget_maker",
                "join" => "",
                "where" => " widget_maker.id='".$id."'",
                "edit" => "edit",
                "thanks" => "editThanx",
                "involvedTables" => [
                    [
                        "saveToTable" => "widget_maker",
                        "dbPrimaryKey" => "widget_maker.id",
                        "id" => $id
                    ]
                ],
                "content" => [
                    [
                        "replace" => "id",
                        "mysqlField" => "id"
                    ],[
                        "replace" => "knot",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "knot",
                        "takeValue" => $knot,
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "knot","snippetType" => "hidden","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "field_type_backend",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "field_type_backend",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "field_type_backend",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => " fields ",
                            "snippetLanguage" => "title",
                            "snippetKnotName" => "id",
                            "snippetOrder" => "pos ASC",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "field_type_frontend",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "field_type_frontend",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "field_type_frontend",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => " fields ",
                            "snippetLanguage" => "title",
                            "snippetKnotName" => "id",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "list_type_backend",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "list_type_backend",
                        "validate" => "",
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "list_type_backend",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => " fields ",
                            "snippetLanguage" => "title",
                            "snippetKnotName" => "id",
                            "snippetFirstOptionText" => "Nicht in Liste anzeigen",
                            "snippetFirstOptionValue" => "",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "title",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "title",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "title","snippetType" => "input","snippetCssClass" => "myInput","snippetCssId" => "","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "required",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "required",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "required",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "@@Ja&amp;1//@@Nein&amp;0",
                            "snippetSeparator" => "//",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ],[
                        "replace" => "position",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "position",
                        "validate" => "string",
                        "properties" => [
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetType" => "dropdownFastQuantity",
                            "snippetFieldName" => "position",
                            "snippetFormName" => "edit",
                            "snippetCssId" => "",
                            "snippetCssClass" => "mySelect",
                            "snippetProps" => "",
                        ]
                    ],[
                        "replace" => "shortcode",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "shortcode",
                        "validate" => "string",
                        "properties" => ["snippetFieldName" => "shortcode","snippetType" => "url_optimized_input","snippetCssClass" => "myInput","snippetCssId" => "url_optimizer","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ],[
                        "replace" => "db_field",
                        "saveToTable" => "widget_maker",
                        "mysqlField" => "db_field",
                        "validate" => "string",
                        "properties" => [
                            "snippetType" => "dropdown_inline",
                            "snippetFieldName" => "db_field",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetValue" => "@@Bitte wählen...&amp;empty//small0 (alphabetisch sortierbar)&amp;small0//small1//small2//small3//small4//big0//big1//big2//big3//big4",
                            "snippetSeparator" => "//",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ]
                ]
            ]
        ]);
        $this->HTML=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
        $this->HTML= str_replace("{knot_redir}",$knot,$this->HTML ?? '');
    }

    private function delete():void{
        /**********************
         * Job: Delete row
         **********************/

        //Vars
        $i=0;
        $myCount=0;
        $rowsNum = parent::variable(["name" => "widgetMakerRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
        $knot = parent::variable(["name" => "knot","default" => "","integer" => true,"session" => true,"cookie" => false],@$_GET["knot"],@$_POST["knot"]);
        do {

            //Var
            $oPost = parent::variable(["name" => "delete".$i,"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["deleteRow"][$i]);

            //Delete
            if($oPost!="") :
                //Delete from database.
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "widget_maker",
                        "where" => "id='".$oPost."'"
                    ]
                ]);
                $myCount++;
            endif;
            $i++;
        } while($i<$rowsNum);

        //Delete widget_maker
        if($myCount==1){
            $counted=$myCount.' @@Widget Feld wurde gelöscht!';
        }else{
            $counted=$myCount.' @@Widget Felder wurden gelöscht!';
        }
        $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "deleted",
                "content" => [
                    [
                        "replace" => "counted",
                        "content" => $counted
                    ],[
                        "replace" => "knot",
                        "content" => $knot
                    ]
                ]
            ]
        ]);
    }

    private function output($__data="" , $__value="" ):void{
        //Output View Layer
        parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "echo",
                "content" => [
                    [
                        "replace" => "content",
                        "content" => $this->HTML
                    ]
                ]
            ]
        ]);
    }
}