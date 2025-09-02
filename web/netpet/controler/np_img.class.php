<?php
/********************************************************************************
 * @File name: np_img.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (11.08.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_img extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "img";

    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();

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

    private function viewInit($__parts="" , $__file="" ){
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

        //Reset Filter
        if($reset==1){
            $rowsNum = parent::variable(["name" => "siteRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],"50");
            $sSearchValue = parent::variable(["name" => "siteSearch","default" => "","integer" => false,"session" => true,"cookie" => false],"");
        }else{
            $rowsNum = parent::variable(["name" => "siteRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
            $sSearchValue = parent::variable(["name" => "siteSearch","default" => "","integer" => false,"session" => true,"cookie" => false],@$_POST["siteSearch"]);
        }
        //echo $rowsNum;
        //Search query for List Controller.
        $where = "";
        if($sSearchValue!="") $where = " and ((img.picture LIKE '%".$sSearchValue."%') or (img.titel LIKE '%".$sSearchValue."%') or (img.id LIKE '%".$sSearchValue."%') or (CONCAT ('imgMobile', img.id) LIKE '%".$sSearchValue."%') or (CONCAT ('imgDesktop', img.id) LIKE '%".$sSearchValue."%'))";

        //Load List Controller
        parent::mvc(["object" => $this->prefix."List","class" => "netpet\core\\np_control_list",
            "construct" => [
                "select" => "img.id,img.picture",
                "from" => "img",
                "join" => "",
                "where" => "img.id != '' ".$where,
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
                "defaultSortDirection" => "up",
                "defaultColNum" => 3,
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
                    [   "replace" => "picture",
                        "databaseField" => "picture",
                        "properties" => [
                            "snippetType" => "pictureUrl",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                        ]
                    ],
                    ["replace" => "id","databaseField" => "id"],
                    [   "replace" => "pictureBig",
                        "databaseField" => "picture"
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

        //Load Edit Controller
        parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
            "construct" => [
                "object" => $this->prefix."View",
                "select" => "   img.id, 
                                img.picture",

                "from" => "img",
                "join" => "",
                "where" => " img.id='".$id."'",
                "edit" => "edit",
                "thanks" => "editThanx",
                "involvedTables" => [
                    [
                        "saveToTable" => "img",
                        "dbPrimaryKey" => "img.id",
                        "id" => $id
                    ]
                ],
                "content" => [
                    [
                        "replace" => "id",
                        "mysqlField" => "id"
                    ],[
                        "replace" => "picture",
                        "saveToTable" => "img",
                        "mysqlField" => "picture",
                        "validate" => "picture",
                        "properties" => [
                            "snippetFieldName" => "picture",
                            "snippetType" => "pictureupload",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetWidth" => "250",
                            "snippetCssId"=> "photo"
                        ]
                    ]
                ]
            ]
        ]);
        $this->HTML=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
        $saved_now = parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "saved_now"]);
        if($saved_now==true){}
    }

    private function delete():void{
        /**********************
         * Job: Delete row
         **********************/
        //Vars
        $i=0;
        $myCount=0;
        $rowsNum = parent::variable(["name" => "siteRowsNum","default" => 50,"integer" => true,"session" => true,"cookie" => false],@$_POST["rowsNumSite"]);
        do {

            //Var
            $oPost = parent::variable(["name" => "delete".$i,"default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["deleteRow"][$i]);

            //Delete
            if($oPost!="") :

                //Select database - explorer_files
                $aFileToDelete = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
                    "data" => [
                        "select" => "img.id, img.picture",
                        "from" => "img",
                        "join" => "",
                        "where" => "id='".$oPost."'",
                        "order" => "id DESC",
                        "limit" => 1
                    ]
                ]);
                $sFile=$aFileToDelete[0]["picture"];

                //Delete User Photo
                if(@$sFile!=""){
                    if(@file_exists($this->root."media/picture/".$sFile)){
                        unlink($this->root."media/picture/".$sFile);
                    }
                }

                //Delete from database.
                parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database", "method" => "delete",
                    "data" => [
                        "from" => "img",
                        "where" => "id='".$oPost."'"
                    ]
                ]);
                $myCount++;
            endif;
            $i++;
        } while($i<$rowsNum);

        //Delete template
        if($myCount==1){
            $counted=$myCount.' @@Bild wurde gelöscht!';
        }else{
            $counted=$myCount.' @@Bilder wurden gelöscht!';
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
                        "replace" => "domain",
                        "content" => $this->domain
                    ]
                ]
            ]
        ]);
    }
}