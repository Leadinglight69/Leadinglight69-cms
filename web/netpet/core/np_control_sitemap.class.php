<?php
/********************************************************************************
@Software: Netpet MVC Framework 2.7 or higher

Copyright (c) 2021 Wolfgang Mundigler (www.feeel.media)
Permission is hereby granted, free of charge, to any person obtaining a copy of
this software and associated documentation files (the “Software”), to deal in
the Software without restriction, including without limitation the rights to
use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies
of the Software, and to permit persons to whom the Software is furnished to
do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS
FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS
OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,
WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR
IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 ********************************************************************************/

namespace netpet\core;
class np_control_sitemap extends \netpet\core\np_config
{
	//Vars
    private $prefix = "sitemap";
	
	//Constructor
	public function __construct($data , $__view){
		//Call extended np_config Class to read it's variables.
		parent::__construct();
        self::viewInit('outer_sitemap,inner_sitemap,robots',$this->prefix.'.html');
        //self::create_sitemap();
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

	public function create_sitemap($__data="" , $__view=""):void{

        $aSitemap = parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
            "data" => [
                "select" => "website.id,website.url,website.lang,website.file",
                "from" => "website ",
                "join" => "",
                "where" => "http_response_code = 200",
                "order" => "url ASC",
                "limit" => ""
            ]
        ]);
        $sites="";
        for($i=0;$i<count($aSitemap);$i++){
            //Create sitemap.xml
            $lastChange=date("Y-m-d", filemtime("../site/html/".$aSitemap[$i]["file"]));
            $sites .= parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                "data" => [
                    "inner" => "inner_sitemap",
                    "content" => [
                        [
                            "replace" => "url",
                            "content" => $this->domain.$aSitemap[$i]["url"]
                        ],[
                            "replace" => "lastChange",
                            "content" => $lastChange
                        ]
                    ]
                ]
            ]);
        }
        $sitemap = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "outer_sitemap",
                "content" => [
                    [
                        "replace" => "sites",
                        "content" => $sites
                    ]
                ]
            ]
        ]);
        $mysitemap = fopen("../../sitemap.xml", "w") or die("Unable to write file!");
        fwrite($mysitemap, $sitemap);
        fclose($mysitemap);

        //Create robots.txt
        $robots = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
            "data" => [
                "inner" => "robots",
                "content" => [
                    [
                        "replace" => "domain",
                        "content" => $this->domain
                    ]
                ]
            ]
        ]);
        $myrobots = fopen("../../robots.txt", "w") or die("Unable to write file!");
        fwrite($myrobots, $robots);
        fclose($myrobots);
	}
}
?>