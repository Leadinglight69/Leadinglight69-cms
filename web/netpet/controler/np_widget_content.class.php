<?php
/********************************************************************************
 * @File name: np_widget_content.php
 * @Description: Admin Section for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (18.08.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_widget_content extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $knot;
    private $prefix = "widgetContent";
    private $aWidget = array();
    private $rowsNum = 50;


    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();

        //Load Login Controller
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 1]]);
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);

        //Vars
        $this->job = $data["job"];
        $this->knot = parent::variable(["name" => "knot_widget_content","default" => "","integer" => true,"session" => true,"cookie" => false],@$_GET["knot"],@$_POST["knot"]);

        //Get Var or Die
        if($this->knot=="")exit ("Es wurde kein Knoten übergeben.");

        //Get Data from Widget
        $this->aWidget = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "*",
                "from" => "widget",
                "join" => "",
                "where" => "id=".$this->knot,
                "order" => "id DESC",
                "limit" => 1
            ]
        ]);
        if(!isset($this->aWidget[0]["name"]))exit ("Es wurde kein Widget gefunden.");

        //Call Methods
        switch ($this->job) {
            case "edit":
                self::viewInit('edit,editThanx,validationError',$this->knot.'Edit.html');
                self::edit();
                break;
            case "delete":
                self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->knot."List.html");
                self::delete();
                break;
            default:
                self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->knot."List.html");
                self::list();
                break;
        }
        self::output(); //Load Login or Admin UI
    }

    private function viewInit($__parts="" , $__file="" ):void{
        //Load View Layer
        parent::mvc(["object" => $this->prefix."View", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "../site/widget/admin/".$__file,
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
        $language = parent::variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false]);

        //Get Data from Widget Maker Data
        $aWidgetMaker = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "   widget_maker.id,
                                widget_maker.db_field,
                                widget_maker.position,
                                widget_maker.list_type_backend,
                                widget_maker.title,
                                fields.type,
                                fields.class,
                                fields.value,
                                fields.title AS 'field_title'",
                "from" => "widget_maker",
                "join" => "LEFT JOIN fields ON widget_maker.list_type_backend = fields.id",
                "where" => "list_type_backend > 0 AND knot=".$this->knot,
                "order" => "position ASC",
                "limit" => ""
            ]
        ]);
        $data = array();
        switch ($this->aWidget[0]["sort"]) {
            case "pasc":
                $data[] = ["replace" => "sorting", "databaseField" => "position"];
                $sortDirection ="down";
                break;
            case "pdesc":
                $data[] = ["replace" => "sorting", "databaseField" => "position"];
                $sortDirection ="up";
                break;
            case "dasc":
                $data[] = ["replace" => "sorting", "databaseField" => "time_date"];
                $sortDirection ="down";
                break;
            case "ddesc":
                $data[] = ["replace" => "sorting", "databaseField" => "time_date"];
                $sortDirection ="up";
                break;
            default:
                $data[] = ["replace" => "sorting", "databaseField" => "position"];
                $sortDirection ="up";
        }
        $data[] = ["replace" => "hidden", "databaseField" => "hidden"];

        for($i=0;$i < count($aWidgetMaker);$i++){
            $data[] = [ "replace" => "td".($i+1),
                "databaseField" => $aWidgetMaker[$i]["db_field"],
                "properties" => [
                    "snippetType" => $aWidgetMaker[$i]["type"],
                    "snippetClass" => "netpet\snippets\\".$aWidgetMaker[$i]["class"]
                ]
            ];
        }

        //Load List Controller
        parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list",
            "construct" => [
                "select" => "*",
                "from" => "widget_content",
                "join" => "",
                "where" => "widget_content.knot =  ".$this->knot,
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
                "defaultSortDirection" => $sortDirection,
                "defaultColNum" => 1,
                "quantityRows" => $this->rowsNum,
                "quantityPages" => 10,
                "searchContent" => [],
                "tableContent" => $data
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

        //Get Data from Widget Maker
        $aWidgetMaker = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "   widget_maker.id,
                                widget_maker.db_field,
                                widget_maker.position,
                                widget_maker.required,
                                widget_maker.field_type_backend,
                                widget_maker.title,
                                fields.type,
                                fields.class,
                                fields.value,
                                fields.title AS 'field_title'",
                "from" => "widget_maker",
                "join" => "LEFT JOIN fields ON widget_maker.field_type_backend = fields.id",
                "where" => "field_type_backend > 0 AND knot=".$this->knot,
                "order" => "position ASC",
                "limit" => ""
            ]
        ]);

        //Get Position
        $aPos = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "position",
                "from" => "widget_content",
                "join" => "",
                "where" => "knot=".$this->knot,
                "order" => "position DESC",
                "limit" => 1
            ]
        ]);
        $data = array();
        $data[] = [ "replace" => "id",
                    "mysqlField" => "id"
        ];

        //Sorting
        if(@$this->aWidget[0]["sort"]=="pasc" || @$this->aWidget[0]["sort"]=="pdesc"){
            $data[] = [ "replace" => "sorting",
                "saveToTable" => "widget_content",
                "mysqlField" => "position",
                "validate" => "string",
                "defaultValue" => (@$aPos[0]["position"] + 1),
                "properties" => [
                    "snippetClass" => "netpet\snippets\\np_snippet_form",
                    "snippetType" => "dropdownFastQuantity",
                    "snippetFieldName" => "position",
                ]
            ];
        } else if(@$this->aWidget[0]["sort"]=="dasc" || @$this->aWidget[0]["sort"]=="ddesc"){
            $data[] = [ "replace" => "sorting",
                "saveToTable" => "widget_content",
                "mysqlField" => "time_date",
                "validate" => "string",
                "properties" => [
                    "snippetClass" => "netpet\snippets\\np_snippet_form",
                    "snippetType" => "datepicker",
                    "snippetFieldName" => "time_date",
                ]
            ];
        }

        //Hidden
        $data[] = [
            "replace" => "hidden",
            "saveToTable" => "widget_content",
            "mysqlField" => "hidden",
            "properties" => [
                "snippetType" => "dropdown_inline",
                "snippetFieldName" => "hidden",
                "snippetClass" => "netpet\snippets\\np_snippet_form",
                "snippetValue" => "Nein//Ja",
                "snippetSeparator" => "//",
                "snippetCssId" => "",
                "snippetCssClass" => "",
                "snippetProps" => ""
            ]
        ];

        //Knot
        $data[] = [
            "replace" => "knot",
            "saveToTable" => "widget_content",
            "mysqlField" => "knot",
            "takeValue" => $this->knot
        ];

        for($i=0;$i < count($aWidgetMaker);$i++){
            $required="string";
            if($aWidgetMaker[$i]["type"] == "pictureupload")$required="picture";
            if($aWidgetMaker[$i]["type"] == "upload")$required="file";
            if(@$aWidgetMaker[$i]["required"]==0)$required="";
            $data[] = [
                "replace" => $aWidgetMaker[$i]["db_field"],
                "saveToTable" => "widget_content",
                "mysqlField" => $aWidgetMaker[$i]["db_field"],
                "validate" => $required,
                "properties" => [
                    "snippetType" => $aWidgetMaker[$i]["type"],
                    "snippetClass" => "netpet\snippets\\".$aWidgetMaker[$i]["class"],
                    "snippetFieldName" => $aWidgetMaker[$i]["db_field"],
                    "snippetCssId" => $aWidgetMaker[$i]["db_field"]
                ]
            ];
        }

        //Load Edit Controller
        parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
            "construct" => [
                "object" => $this->prefix."View",
                "select" => "*",
                "from" => "widget_content",
                "join" => "",
                "where" => " widget_content.id='".$id."'",
                "edit" => "edit",
                "thanks" => "editThanx",
                "involvedTables" => [
                    [
                        "saveToTable" => "widget_content",
                        "dbPrimaryKey" => "widget_content.id",
                        "id" => $id
                    ]
                ],
                "content" => $data
            ]
        ]);
        $this->HTML=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
        $saved_now = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "saved_now"]);
    }

    private function delete():void{
        /**********************
         * Job: Delete row
         **********************/

        //Vars
        $i=0;
        $myCount=0;
        do {

            //Var
            $oPost = parent::variable(["name" => "delete".$i,"default" => "","integer" => true,"session" => false,"cookie" => false],@$_POST["deleteRow"][$i]);

            //Delete
            if($oPost!="") :
                //Delete from database.
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "widget_content",
                        "where" => "id=".$oPost
                    ]
                ]);
                $myCount++;
            endif;
            $i++;
        } while($i < $this->rowsNum);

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
        parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "echo",
                "content" => [
                    [
                        "replace" => "content",
                        "content" => $this->HTML
                    ],[
                        "replace" => "widgetName",
                        "content" => $this->aWidget[0]["name"]
                    ]
                ]
            ]
        ]);
    }
}