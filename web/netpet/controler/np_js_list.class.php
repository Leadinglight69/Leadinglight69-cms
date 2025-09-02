<?php
/********************************************************************************
 * @File name: np_js_list.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (24.08.2023)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

namespace netpet\controler;
class np_js_list extends \netpet\core\np_config
{
    // Declare Variables
    private $HTML;
    private $job;
    private $prefix = "js_list";
    private $file;
    private $pid;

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
            case "js_list":
                self::viewInit('editThanx,form,innerList',$this->prefix.'.html');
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
        $action = parent::variable(["name" => "action","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["action"]);
        $this->pid= parent::variable(["name" => "pid","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["pid"],@$_GET["pid"]);
        $jsChain="";

        //Save
        if($action=="saveJsList" && $this->pid != "" && is_array($_POST["jsRow"] ?? '')){
            for($i=0;$i<count($_POST["jsRow"]);$i++){
                if($i!=0)$jsChain .= "####";
                $jsChain .= parent::variable(["name" => "jsRow","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["jsRow"][$i],@$_GET["jsRow"][$i]);
            }
            parent::mvc(["object" => "saveJsChain","class" => "netpet\model\\np_database", "method" => "save",
                "data" => [
                    "to" => "website",
                    "where" => "website.id=".$this->pid,
                    "data" => [
                        [
                            "tableField" => "js_chain",
                            "value" => $jsChain
                        ]
                    ]
                ]
            ]);
        }

        //Select database - Website
        $aSite = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "website.id,website.file,website.js_chain",
                "from" => "website",
                "join" => "",
                "where" => "id='".$this->pid."'",
                "order" => "id DESC",
                "limit" => 1
            ]
        ]);
        $aJs = explode("####",$aSite[0]["js_chain"] ?? '');

        //Js Rows Template
        $dir    = '../site/js/';
        $files_in_dir = self::scanAllDir($dir);
        array_unshift($files_in_dir,"global.js");
        $rows="";
        $rows_num=0;
        for($i=0;$i<count($files_in_dir);$i++){
            if (str_contains($files_in_dir[$i], '.js')) {
                $checked="";
                $disabled="";
                for($c=0;$c<count($aJs);$c++){
                    if($aJs[$c]==$files_in_dir[$i])$checked="checked";
                    if($files_in_dir[$i]=="global.js")$disabled="disabled";
                }
                $rows .= parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "innerList",
                        "content" => [
                            [
                                "replace" => "js_file",
                                "content" => $files_in_dir[$i]
                            ],[
                                "replace" => "checked",
                                "content" => $checked
                            ],[
                                "replace" => "disabled",
                                "content" => $disabled
                            ],
                        ]
                    ]
                ]);
                $rows_num ++;
            }
        }

        $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "form",
                "content" => [
                    [
                        "replace" => "website",
                        "content" => $aSite[0]["file"]
                    ],[
                        "replace" => "rows",
                        "content" => $rows
                    ]
                ]
            ]
        ]);

    }

    private function scanAllDir($dir) {
        $result = [];
        foreach(scandir($dir) as $filename) {
            if ($filename[0] === '.') continue;
            $filePath = $dir . '/' . $filename;
            if (is_dir($filePath)) {
                foreach (self::scanAllDir($filePath) as $childFilename) {
                    $result[] = $filename . '/' . $childFilename;
                }
            } else {
                if($filename != "global.js" && !str_contains($filename, '.min.js'))$result[] = $filename;
                //$result[] = $filename;
            }
        }
        return $result;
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
                    ],[
                        "replace" => "pid",
                        "content" => $this->pid
                    ]
                ]
            ]
        ]);
    }
}