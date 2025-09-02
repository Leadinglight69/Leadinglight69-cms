<?php
/********************************************************************************
 * @File name: np_js.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (10.08.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_js extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "js";
    private $file;

    // Constructor
    public function __construct($data, $__value){
        //Call extended np_config Class.
        parent::__construct();

        //Load Login Controller
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 1]]);
        parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);
        $this->file= parent::variable(["name" => "file","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["file"],@$_GET["file"]);

        //Vars
        $this->job = $data["job"];

        //Call Methods
        switch ($this->job) {
            case "js":
                self::viewInit('editThanx,ace',$this->prefix.'.html');
                self::edit();
                self::output(); //Load Login or Admin UI
                break;
            default:
                echo "Default Job";
                break;
        }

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

    private function edit():void{
        /**********************
         * Job: Edit Website
         **********************/

        //Vars
        $action = parent::variable(["name" => "id","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["action"]);
        $ace = parent::variable(["name" => "ace","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["ace"]);

        //Filenames
        $filename = '../site/js/'.$this->file;
        $filename_min_js = str_replace(".js",".min.js",$filename ?? '');

        //Save File with new Data + create min.js
        if($action=="saveSource"){
            $txt =htmlspecialchars_decode($ace,ENT_QUOTES);
            if($ace==""){
                echo "<p style='color:red'>Es wurden keine Daten für die Quelldatei übermittelt. Daher wird die aktuelle Version nicht ersetzt. Es könnte auch sein dass verbotene Zeichen enthalten waren und daher die Variable aus Sicherheitsgründen entleert wurde..</p>";
            }else{
                $myfile = fopen($filename, "w") or die("Unable to open file!");
                fwrite($myfile, $txt);
                fclose($myfile);

                if($filename_min_js!="" && $this->pseudoMinJs==false){
                    $uglifyJs = parent::mvc(["object" => "uglifyJS", "class" => "netpet\model\\np_uglifyjs","method" => "js",
                        "data" => [
                            "input_file" => $filename
                        ]
                    ]);
                    $my_min_file = fopen($filename_min_js, "w") or die("Unable to open file!");
                    fwrite($my_min_file, $uglifyJs);
                    fclose($my_min_file);
                }
            }
        }

        //Create Source File if not exists
        $myfile = "";
        if (file_exists($filename)) {
            $myfile = file_get_contents($filename);
        }

        $this->HTML .= parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "ace",
                "content" => [
                    [
                        "replace" => "ace_snippet",
                        "content" => $myfile,
                        "properties" => [
                            "mode" => "javascript", //javascript,html,php,css
                            "snippetType" => "ace_editor",
                            "snippetName" => "CSSAce",
                            "snippetClass" => "netpet\snippets\\np_snippet_ace",
                        ]
                    ],[
                        "replace" => "file",
                        "content" => $this->file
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
                        "replace" => "domain",
                        "content" => $this->domain
                    ],[
                        "replace" => "gitMode",
                        "content" => $gitMode
                    ]
                ]
            ]
        ]);
    }
}