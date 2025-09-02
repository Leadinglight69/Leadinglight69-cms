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

namespace netpet\snippets;
class np_snippet_ace extends \netpet\core\np_config
{
		
	//Vars
	private $innerHTML;
	private $snippetPath;
    private $snippetMediaDir;
    
	//Constructor	
	public function __construct($__data="" , $__value=""){	
        
	   //Call extended np_config Class to read it�s variables.
		parent::__construct();
        
		//Inner HTML of snipets/form.html
		$this->innerHTML="ace_editor";
		
        //Load View Layer
        $this->snippetPath=$this->root."/netpet/snippets";
        $this->snippetMediaDir=$this->defaultRootDir."/media";
        parent::mvc(["object" => "myAceSnippets","class" => "netpet\core\\np_view",
            "construct" => [
                "file" => $this->snippetPath."/ace.html",
                "outer" => "snippet",
                "inner" => $this->innerHTML
            ]
        ]);
	}
		
	// Snippets	
	public function snippet($data , $__value=""):string{

		$__sContent=$data["content"];
		$__aProperties=$data["properties"];

		//Default settings
		if(isset($__aProperties["mode"])!=1){
			$__aProperties["mode"]="html";
		}

		switch ($__aProperties["snippetType"]) {
			case "ace_editor":
                $__sContent = str_replace("`","",$__sContent ?? '');
                //Load Template
                $sSnippet=parent::mvc(["object" => "myAceSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "ace_editor",
                        "content" => [
                            [
                                "replace" => "content",
                                "content" => htmlspecialchars($__sContent )
                            ],[
                                "replace" => "mode",
                                "content" => @$__aProperties["mode"]
                            ],[
                                "replace" => "snippetName",
                                "content" => @$__aProperties["snippetName"]
                            ]
                        ]
                    ]
                ]);
				break;

			default:
				$sSnippet= "No snippet selected";
				break;
		}
		
		//Return snippet.
		return $sSnippet;

	}
	
}
?>