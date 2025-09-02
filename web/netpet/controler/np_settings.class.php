<?php
/********************************************************************************
 * @File name: np_settings.php
 * @Description: Settings for Website.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (08.02.2023)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_settings extends \netpet\core\np_config
{
    // Declare Variables
    private $prefix = "settings";
    private $template = "settings.html";
    private $HTML;
    private $userData;
    private $allUserData;

    // Constructor
    public function __construct($data, $__value){

        //Call extended np_config Class.
        parent::__construct();

        //Call Methods
        self::viewInit(); //Load View Layer
        self::userInit();
        self::templateInit();
        self::output();
    }

    public function viewInit():void{
        //Load View Layer
        parent::mvc(["object" => $this->prefix."View", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/".$this->template,
                "outer" => "index",
                "inner" => "edit,editThanx,validationError"
            ]
        ]);
    }

    public function userInit():void{
        //Load Login Controller
        parent::mvc(["object" => "myLogin", "class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 2]]);
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);
        $this->userData = parent::mvc(["object" => "myLogin", "class" => "netpet\core\\np_control_login", "method" => "userData"]);
        /*$this->allUserData = parent::mvc(["object" => "myUserDatabase", "class" => "netpet\model\\np_database", "method" => "select",
            "data" => [
                "select" => "*",
                "from" => "user",
                "join" => "",
                "where" => "user.id = " . $this->userData[0]["userID"],
                "order" => "user.id ASC",
                "limit" => 1
            ]
        ]);
        print_r( $this->userData[0]["url"]);*/

    }

    public function templateInit():void{

        //Load Edit Controller
        parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit",
            "construct" => [
                "object" => $this->prefix."View",
                "select" => "*",
                "from" => "user",
                "join" => "",
                "where" => " user.id='".$this->userData[0]["userID"]."'",
                "edit" => "edit",
                "thanks" => "editThanx",

                "involvedTables" => [
                    [
                        "saveToTable" => "user",
                        "dbPrimaryKey" => "user.id",
                        "id" => $this->userData[0]["userID"]
                    ]
                ],
                "content" => [
                    [
                        "replace" => "id",
                        "mysqlField" => "id"
                    ],[
                        "replace" => "photo",
                        "saveToTable" => "user",
                        "mysqlField" => "photo",
                        "validate" => "picture",
                        "properties" => [
                            "snippetType" => "pictureupload_frontend",
                            "snippetFieldName" => "photo",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetWidth" => "500",
                            "snippetCssId"=> "photo",
                            "snippetCssClass"=> "upload"
                        ]
                    ]
                ]
            ]
        ]);
        /*
                    ,[
                        "replace" => "company",
                        "saveToTable" => "user",
                        "mysqlField" => "company",
                        "properties" => ["snippetFieldName" => "company","snippetType" => "input","snippetCssId" => "company","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                    ]
         */

        $this->HTML.=parent::mvc(["object" => $this->prefix."Edit","class" => "netpet\core\\np_control_edit","method" => "output"]);
    }

    public function output($__data="" , $__value="" ):void{
        //Output View Layer
        parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "echo",
                "content" => [
                    [
                        "replace" => "content",
                        "content" => $this->HTML
                    ],[
                        "replace" => "url",
                        "content" => $this->userData[0]["url"]
                    ]
                ]
            ]
        ]);
    }

}