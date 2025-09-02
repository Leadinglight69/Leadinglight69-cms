<?php
/********************************************************************************
 * @File name: np_login_box.php
 * @Description: Login Box for Frontend.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (17.01.2023)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_login_box extends \netpet\core\np_config
{
	// Declare Variables
    private $HTML;
    private $loginStatus;
    //private $aUserData;

	// Constructor
	public function __construct($data, $__value){
		//Call extended np_config Class to read it's variables.
		parent::__construct();

        //Call Methods
        self::viewInit(); //Load View Layer
        self::loginStatus(); //Load Login Controller
        //$this->aUserData=parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "userData"]);
        self::output();

	}

    private function viewInit($__data="" , $__value="" ):void{
        //Load View Layer
        parent::mvc(["object" => "myView", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/login.html",
                "outer" => "index",
                "inner" => "logout,login,loginError,logedIn"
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
                "rightId" => 2
            ]
        ]);
        //Login Status
        //$this->loginStatus = parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "status"]);
        $this->HTML=parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "output"]);
    }

    private function output($__data="" , $__value="" ):void{
        //Output View Layer
        parent::mvc(["object" => "myView","class" => "netpet\core\\np_view","method" => "output",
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