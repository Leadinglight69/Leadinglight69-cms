<?php
/********************************************************************************
 * @File name: np_admin.php
 * @Description: Admin Section for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (26.07.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_admin extends \netpet\core\np_config
{
	// Declare Variables
    private $cssCacheFix;
    private $jsCacheFix;
    private $HTML;
    private $widgetMenu;
    private $loginStatus;
    private $aUserData;

	// Constructor
	public function __construct($data, $__value){
		//Call extended np_config Class to read it's variables.
		parent::__construct();

        //Call Methods
        self::cacheFix(); //Cache Fix
        self::viewInit(); //Load View Layer
        self::loginStatus(); //Load Login Controller
        $this->aUserData=parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "userData"]);
        self::widgetMenu(); //Load Widget Menu
        self::contentSwitch();
        self::output();
	}

    private function cacheFix($__data="" , $__value="" ):void{
        //Cache Fix
        $filename = 'template/css/style.css';
        if (file_exists($filename)) {
            $this->cssCacheFix = filemtime($filename);
        }
        $filename = 'template/js/web.js';
        if (file_exists($filename)) {
            $this->jsCacheFix = filemtime($filename);
        }
	}

    private function viewInit($__data="" , $__value="" ):void{
        //Load View Layer
        parent::mvc(["object" => "myView", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/view.html",
                "outer" => "view",
                "inner" => "logout,login,loginError,logedIn,page,pageCustomer,widgetMenuRow"
            ]
        ]);
    }

    private function loginStatus($__data="" , $__value="" ):void{
        //Load Login Controller
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login",
            "construct" => [
                "object" => "myView",
                "loginTemplate" => "login",
                "errorTemplate" => "loginError",
                "logedInTemplate" => "logedIn",
                "rightId" => 1
            ]
        ]);
        //Login Status
        $this->loginStatus = parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "status"]);
    }

    private function widgetMenu($__data="" , $__value="" ):void
    {
        //Select database
        $aWidgetMenu = parent::mvc(["object" => "myDatabase", "class" => "netpet\model\\np_database", "method" => "select",
            "data" => [
                "select" => "widget.id,widget.lang,widget.file,widget.shortcode,widget.name",
                "from" => "widget",
                "join" => "",
                "where" => "id>0",
                "order" => "id DESC",
                "limit" => ""
            ]
        ]);
        for($i=0;$i < count($aWidgetMenu);$i++){
            $this->widgetMenu .= parent::mvc(["object" => "myView","class" => "netpet\core\\np_view","method" => "template",
                "data" => [
                    "inner" => "widgetMenuRow",
                    "content" => [
                        [
                            "replace" => "knot",
                            "content" => $aWidgetMenu[$i]["id"]
                        ],[
                            "replace" => "name",
                            "content" => $aWidgetMenu[$i]["name"]
                        ]
                    ]
                ]
            ]);
        }
    }

    private function contentSwitch($__data="" , $__value="" ):void{
        if($this->loginStatus===true){

            //Logout Part
            $logout=parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "output"]);

            //Switch
            switch ($this->aUserData[0]["user_group"]) {
                case 1:
                    $part="page";//Agentur
                    break;
                case 2:
                    $part="pageCustomer";//Kunde
                    break;
            }

            //Logged In - Load template
            $this->HTML=parent::mvc(["object" => "myView","class" => "netpet\core\\np_view","method" => "template",
                "data" => [
                    "inner" => $part,
                    "content" => [
                        [
                            "replace" => "logout",
                            "content" => $logout
                        ],[
                            "replace" => "widgetMenu",
                            "content" => $this->widgetMenu
                        ]
                    ]
                ]
            ]);
        }else{
            //Logged Out - Load template
            $this->HTML=parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "output"]);
        }
    }

    private function output($__data="" , $__value="" ):void{

        //$twoCols = "item4Span";

        //Output View Layer
        $gitMode="gitModeTrueFalse";
        if($this->gitMode == true)$gitMode="gitModeTrue";
        $gitModeNotice="<span style='color:green'>Local</span>";
        if($this->gitMode == true)$gitModeNotice="<span style='color:red'>Remote</span>";
        parent::mvc(["object" => "myView","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "echo",
                "content" => [
                    [
                        "replace" => "content",
                        "content" => $this->HTML
                    ],[
                        "replace" => "cssCacheFix",
                        "content" => $this->cssCacheFix
                    ],[
                        "replace" => "jsCacheFix",
                        "content" => $this->jsCacheFix
                    ],[
                        "replace" => "gitModeStatus",
                        "content" => $gitMode
                    ],[
                        "replace" => "gitModeNotice",
                        "content" => $gitModeNotice
                    ]
                ]
            ]
        ]);
    }

}