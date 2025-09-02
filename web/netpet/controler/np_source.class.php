<?php
/********************************************************************************
 * @File name: np_source.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (26.07.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_source extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $knot;
    private $prefix = "source";
    private $aSourceData;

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
            case "website":
                self::viewInit('ace_website,ace_template,ace_widget',$this->prefix.'.html');
                self::edit("website");
                break;
            case "template":
                self::viewInit('ace_website,ace_template,ace_widget',$this->prefix.'.html');
                self::edit("template");
                break;
            case "widget":
                self::viewInit('ace_website,ace_template,ace_widget',$this->prefix.'.html');
                self::edit("widget");
                break;
            default:
                echo "Default Job";
                //self::viewInit('outerList,innerList,sliderButton,sliderButtonActive,sliderBack,sliderNext,searchForm,deleted',$this->prefix."List.html");
                //self::list();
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

    private function edit($mode="website"):void{
        /**********************
         * Job: Edit Website
         **********************/

        //Vars
        $id = parent::variable(["name" => "id","default" => "","integer" => true,"session" => false,"cookie" => false],@$_GET["id"],@$_POST["id"]);
        $action = parent::variable(["name" => "id","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["action"]);
        $ace = parent::variable(["name" => "ace","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["ace"]);
        //$ace = @$_POST["ace"];

        if($mode == "website"){
            $part="ace_website";
            $this->aSourceData = parent::mvc(["object" => "myListDatabase","class" => "netpet\model\\np_database","method" => "select",
                "data" => [
                    "select" => "   website.id, 
                                    website.template,
                                    website.active,
                                    website.lang,
                                    website.url,
                                    website.file,
                                    website.titel,
                                    website.description,
                                    website.picture",
                    "from" => "website",
                    "join" => "",
                    "where" => "id = ".$id,
                    "order" => "id ASC",
                    "limit" => 1
                ]
            ]);

            //Filename
            $filename = '../site/html/'.$this->aSourceData[0]["file"];

        }else if($mode == "template"){
            $part="ace_template";
            $this->aSourceData = parent::mvc(["object" => "myListDatabase","class" => "netpet\model\\np_database","method" => "select",
                "data" => [
                    "select" => "   template.id,
                                    template.file",
                    "from" => "template",
                    "join" => "",
                    "where" => "id = ".$id,
                    "order" => "id ASC",
                    "limit" => 1
                ]
            ]);

            //Filename
            $filename = '../site/template/'.$this->aSourceData[0]["file"];
        }else if($mode == "widget"){
            $part="ace_widget";
            $this->aSourceData = parent::mvc(["object" => "myListDatabase","class" => "netpet\model\\np_database","method" => "select",
                "data" => [
                    "select" => "   widget.id,
                                    widget.name,
                                    widget.file",
                    "from" => "widget",
                    "join" => "",
                    "where" => "id = ".$id,
                    "order" => "id ASC",
                    "limit" => 1
                ]
            ]);

            //Filename
            $filename = '../site/widget/'.$this->aSourceData[0]["file"];
        }

        //Save File with new Data
        if($action=="saveSource"){

            $txt =htmlspecialchars_decode($ace,ENT_QUOTES);
            if($ace==""){
                echo "<p style='color:red'>Es wurden keine Daten für die Quelldatei übermittelt. Daher wird die aktuelle Version nicht ersetzt. Es könnte auch sein dass verbotene Zeichen enthalten waren und daher die Variable aus Sicherheitsgründen entleert wurde..</p>";
            }else{
                $myfile = fopen($filename, "w") or die("Unable to open file!");
                fwrite($myfile, $txt);
                fclose($myfile);
            }

        }

        //Create Source File if not exists
        $myfile = "";
        if (file_exists($filename)) {
            $myfile = file_get_contents($filename);
        }

        $this->HTML .= parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => $part,
                "content" => [
                    [
                        "replace" => "ace_snippet",
                        "content" => $myfile,
                        "properties" => [
                            "mode" => "html", //javascript,html,php,css
                            "snippetType" => "ace_editor",
                            "snippetName" => "SourceAce",
                            "snippetClass" => "netpet\snippets\\np_snippet_ace",
                        ]
                    ],[
                        "replace" => "id",
                        "content" => $id
                    ],[
                        "replace" => "file",
                        "content" => $this->aSourceData[0]["file"]
                    ],[
                        "replace" => "widgetName",
                        "content" => @$this->aSourceData[0]["name"]
                    ],[
                        "replace" => "mode",
                        "content" => $mode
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