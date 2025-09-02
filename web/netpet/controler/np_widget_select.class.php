<?php
/********************************************************************************
 * @File name: np_widget_select.php
 * @Description: Admin Section for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (16.09.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_widget_select extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "widgetSelect";

    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();

        //Load Login Controller
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 1]]);
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);

        self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->prefix."List.html");
        self::list();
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
            $rowsNum = parent::variable(["name" => "widgetSelectRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],"50");
            $sSearchValue = parent::variable(["name" => "widgetSelectSearch".$this->prefix,"default" => "","integer" => false,"session" => true,"cookie" => false],"");
        }else{
            $rowsNum = parent::variable(["name" => "widgetSelectRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
            $sSearchValue = parent::variable(["name" => "widgetSelectSearch".$this->prefix,"default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteSearch"]);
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