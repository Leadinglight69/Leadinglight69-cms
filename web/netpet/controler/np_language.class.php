<?php
/********************************************************************************
 * @File name: np_language.php
 * @Description: Language Switch for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (26.07.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_language extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $language;
    private $action;
    private $prefix = "language";

    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();

        //Load Login Controller
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 1]]);
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);

        //Vars
        $this->language = $data["language"];
        $this->action = $data["action"];

        //Call Methods
        self::viewInit('languageSwitch,reload',$this->prefix.'Switch.html');
        self::template(); //Create Language Switch Template
        if($this->action == "switch")self::reload(); //Reload Backend
        self::output(); //Output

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

    private function template():void{
         /**********************
         * Language Switch Template
         **********************/

        $this->HTML=parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "languageSwitch",
                "content" => [
                    [
                        "replace" => "languageSwitch",
                        "content" => $this->language,
                        "properties" => [
                            "snippetType" => "dropdown",
                            "snippetFieldName" => "language",
                            "snippetClass" => "netpet\snippets\\np_snippet_form",
                            "snippetTableName" => " language ",
                            "snippetLanguage" => "de",
                            "snippetKnotName" => "value",
                            "snippetCssId" => "",
                            "snippetCssClass" => "",
                            "snippetProps" => ""
                        ]
                    ]
                ]
            ]
        ]);
    }

    private function reload():void{
        /**********************
         * Reload Backend
         **********************/

        $this->HTML .= parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "reload",
                "content" => ""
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