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
class np_snippet_form extends \netpet\core\np_config
{
		
	//Vars
	private $netpet;
	private $jsonData; //JSON object to convert data.
	private $innerHTML;
	private $snippetPath;
    private $snippetMediaDir;
    
	//Constructor	
	public function __construct($__data="" , $__value=""){	
        
	   //Call extended np_config Class to read it�s variables.
		parent::__construct();
        
		//Inner HTML of snipets/form.html
		$this->innerHTML="input,email,inputDropdown,checkbox,radio,hidden,password,textarea,wysiwyg,wysiwygwithimageupload,dropdown,innerdropdown,upload,frontendUpload,pictureupload,pictureupload_frontend,picture,colorpicker,multiple,datepicker,multibleCheckbox,outerMultibleCheckbox,innerFastQuant,url_input,lazyPicture,lazyOwlPicture";
		
        //Load View Layer
        $this->snippetPath=$this->root."/netpet/snippets";
        $this->snippetMediaDir=$this->defaultRootDir."/media";
        parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view",
            "construct" => [
                "file" => $this->snippetPath."/form.html",
                "outer" => "snippet",
                "inner" => $this->innerHTML
            ]
        ]);
	}
		
	// Snippets	
	public function snippet($data , $__value=""):string{
		//Decode JSON formated data to a array.
		$__sContent=$data["content"];
		$__aProperties=$data["properties"];

		//Default settings
		if(isset($__aProperties["snippetKnotName"])!=1){
			$__aProperties["snippetKnotName"]="value";
		}
		if(isset($__aProperties["snippetProps"])!=1){
			$__aProperties["snippetProps"]="";
		}
		if(isset($__aProperties["snippetCssClass"])!=1){
			$__aProperties["snippetCssClass"]="";
		}else{
			$__aProperties["snippetCssClass"]=" ".$__aProperties["snippetCssClass"];
		}
		if(isset($__aProperties["snippetCssId"])!=1){
			$__aProperties["snippetCssId"]="";
		}else{
			$__aProperties["snippetCssId"]="" . $__aProperties["snippetCssId"];
		}
		if(isset($__aProperties["snippetLanguage"])!=1){
			$__aProperties["snippetLanguage"]="name";
		}else{
			$__aProperties["snippetLanguage"]=$__aProperties["snippetLanguage"];
		}
		if(isset($__aProperties["snippetOrder"])!=1){
			$__aProperties["snippetOrder"]="id asc";
		}else{
			$__aProperties["snippetOrder"]=$__aProperties["snippetOrder"];
		}
		if(isset($__aProperties["showSelectedItems"])!=1){
			$__aProperties["showSelectedItems"]="false";
		}else{
			$__aProperties["showSelectedItems"]=$__aProperties["showSelectedItems"];
		}
		if(isset($__aProperties["snippetSelect"])!=1){
			$__aProperties["snippetSelect"]="";
		}else{
			$__aProperties["snippetSelect"]=$__aProperties["snippetSelect"];
		}
		if(isset($__aProperties["snippetJoin"])!=1){
			$__aProperties["snippetJoin"]="";
		}else{
			$__aProperties["snippetJoin"]=$__aProperties["snippetJoin"];
		}
		if(isset($__aProperties["snippetLimit"])!=1){
			$__aProperties["snippetLimit"]="";
		}else{
			$__aProperties["snippetLimit"]=$__aProperties["snippetLimit"];
		}
		if(isset($__aProperties["snippetSelectAll"])!=1){
			$__aProperties["snippetSelectAll"]="false";
		}else{
			$__aProperties["snippetSelectAll"]=$__aProperties["snippetSelectAll"];
		}
		switch ($__aProperties["snippetType"]) {
			case "formatDate":                
				$sSnippet= date("d.m.Y", strtotime($__sContent));
				break;
            case "formatDateDay":
                //$tage = array("Sonntag", "Montag", "Dienstag", "Mittwoch", "Donnerstag", "Freitag", "Samstag");
                $tage = array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");
                $tag = date("w", strtotime($__sContent));
				$sSnippet= $tage[$tag];
				break;
			case "formatTime":
				$__sContent= explode(":",$__sContent ?? '');
				$sSnippet=$__sContent[0].":".$__sContent[1]."h";
				break;
			case "formatDateTime":
				if($__sContent=="0000-00-00 00:00:00"){
					$sSnippet= "@@No date";
				}else{ 
					$sSnippet= date("j.n.Y  H:i:s", strtotime($__sContent));
				}
				break;
			case "dayDuration":				
				$dayDuration=strtotime($__sContent)-time() ;					
				$dur=ceil($dayDuration/(60*60*24));
				if($dur<=0)$dur=0;
				$sSnippet= $dur+1;
				break;
			case "urlencode":			
				$sSnippet= urlencode($__sContent);
				break;
            case "urlForBackend":
                //$sSnippet = urlencode($__sContent);
                $sSnippet = str_replace("/","/&shy;",$__sContent ?? '');
                break;
            case "email":
                $maxlength="240";
                if(@$__aProperties["maxlength"]>=1)$maxlength=$__aProperties["maxlength"];

                //Load Template
                $sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "email",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => @$__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ],[
                                "replace" => "maxlength",
                                "content" => $maxlength
                            ]
                        ]
                    ]
                ]);

                $sSnippet= $sSnippet;
                break;
			case "input":
				$maxlength="240";
				if(@$__aProperties["maxlength"]>=1)$maxlength=$__aProperties["maxlength"];

				//Load Template
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "input",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => @$__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ],[
                                "replace" => "maxlength",
                                "content" => $maxlength
                            ]
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
				break;
			case "input_utf8":
			
				
				$maxlength="240";
				if(@$__aProperties["maxlength"]>=1)$maxlength=$__aProperties["maxlength"];
				
				if (mb_detect_encoding($__sContent, 'UTF-8', true) === false) { 
					$__sContent = utf8_encode($__sContent); 
				}else{
					$__sContent = $__sContent; 
				}
				
				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "input",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => ($__sContent)
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ],[
                                "replace" => "maxlength",
                                "content" => $maxlength
                            ]        
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
				break;
			case "url_optimized_input":

				$__sContent = preg_replace("![^A-Za-z0-9.-]!is","",$__sContent ?? '');
				$__sContent = str_replace(" ","",$__sContent ?? '');
				$__sContent = strtolower ($__sContent ?? '');
				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "url_input",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
				break;
			case "md5password":

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "password",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => ""
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
				break;
			case "datepicker":

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "datepicker",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
				break;


            case "pictureupload_frontend":

                if(!@file_exists($this->root."media/picture/".$__sContent) || $__sContent==""){
                    $__sContent="default.jpg";
                }

                if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }

                $images_dir = $this->defaultRootDir.'/media/tmp/';
                $aImg= explode(".",$__sContent ?? '');
                $img="";
                for($i=0;$i<(count($aImg)-1);$i++){
                    $img.=$aImg[$i];
                }

                $urlPart="";
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];

                $extension=strtolower($aImg[count($aImg)-1]);
                if($extension == "jpg" && $this->webpMode==true)$extension = "webp";
                $img.="_resized_".$__aProperties["snippetWidth"].$urlPart.".".$extension;
                $img2=$img;
                $img=$images_dir.str_replace(" ","%20",$img ?? '');

                if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
                {
                    parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "image" => $__sContent,
                            "ratio" =>  $snippetCrop,
                            "extensions" => "all"
                        ]
                    ]);
                }

                //Load Template
                $sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "pictureupload_frontend",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "width",
                                "content" => $__aProperties["snippetWidth"]
                            ],[
                                "replace" => "height",
                                "content" => @$__aProperties["snippetHeight"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ],[
                                "replace" => "img",
                                "content" => $img
                            ],[
                                "replace" => "snippetMediaDir",
                                "content" => $this->snippetMediaDir
                            ]
                        ]
                    ]
                ]);
                $sSnippet= $sSnippet;
                break;

			case "pictureupload":
          
				if(!@file_exists($this->root."media/picture/".$__sContent) || $__sContent==""){
                    $__sContent="default.jpg";
                }
				
                if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }

				$images_dir = $this->defaultRootDir.'/media/tmp/';
				$aImg= explode(".",$__sContent ?? '');
				$img="";
				for($i=0;$i<(count($aImg)-1);$i++){
					$img.=$aImg[$i];
				}
                
                $urlPart="";    
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];
                
                $extension=strtolower($aImg[count($aImg)-1]); 
                if($extension == "jpg" && $this->webpMode==true)$extension = "webp";
				$img.="_resized_".$__aProperties["snippetWidth"].$urlPart.".".$extension;
				$img2=$img;
				$img=$images_dir.str_replace(" ","%20",$img ?? '');
				
				if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
				{
					parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "image" => $__sContent,
                            "ratio" =>  $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);
				}
				
				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "pictureupload",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "width",
                                "content" => $__aProperties["snippetWidth"]
                            ],[
                                "replace" => "height",
                                "content" => @$__aProperties["snippetHeight"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ],[
                                "replace" => "img",
                                "content" => $img
                            ],[
                                "replace" => "snippetMediaDir",
                                "content" => $this->snippetMediaDir
                            ]    
                        ]
                    ]
                ]);
				$sSnippet= $sSnippet;
				break;
			case "picture":
				if(!@file_exists($this->root."media/picture/".$__sContent)|| $__sContent==""){
                    $__sContent="default.jpg";
                }
				
                
				if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }
                
				$images_dir = $this->defaultRootDir.'/media/tmp/';
				$aImg= explode(".",$__sContent ?? '');
				$img="";
				for($i=0;$i<(count($aImg)-1);$i++){
					if($i>=1)$img.=".";
					$img.=$aImg[$i];
				}
                $urlPart="";    
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];
                
                $extension=strtolower($aImg[count($aImg)-1]);
                if($extension == "jpg" && $this->webpMode==true)$extension = "webp";
				$img.="_resized_".$__aProperties["snippetWidth"].$urlPart.".".$extension;
				$img=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img ?? '');
				$img2=$img;
				$img=$images_dir.str_replace(" ","%20",$img ?? '');
				
				if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
				{
					parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);
                    
				}
                
				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "picture",
                        "content" => [
                            [
                                "replace" => "url",
                                "content" => $img
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "id",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]    
                        ]
                    ]
                ]);
				
				$sSnippet= $sSnippet;
				break;

            case "lazyPicture":
				if(!@file_exists($this->root."media/picture/".$__sContent)|| $__sContent==""){
                    $__sContent="default.jpg";
                }

				if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }
                
				$images_dir = $this->defaultRootDir.'/media/tmp/';
				$aImg= explode(".",$__sContent ?? '');
				$img="";
				for($i=0;$i<(count($aImg)-1);$i++){
					if($i>=1)$img.=".";
					$img.=$aImg[$i];
				}
                $urlPart="";    
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];

                //IMG1
                $extension=strtolower($aImg[count($aImg)-1]);
                if($extension == "jpg" && $this->webpMode==true)$extension = "webp";
				$img1=$img."_resized_".$__aProperties["snippetWidth"].$urlPart.".".$extension;
				$img1=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img1 ?? '');
				if(!@file_exists($this->root."media/tmp/".$img1) && $__sContent!="")
				{
					parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);
                    
				}
                list($width, $height, $type, $attr) = getimagesize($this->root."media/tmp/".$img1); 
                
                $widthLo = 768;
                $heightLo = round($height * 768 / $width ) ;
                
                //IMG2
				$img2=$img."_resized_".$widthLo."_".$heightLo.".".$extension;
				$img2=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img2 ?? '');
                
                
                
                
				if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
				{
					parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => $widthLo,
                            "new_height" => $heightLo,
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);

				}
                
                $xImg="x_resized_".$widthLo."_".$heightLo.".png";
				//$xImg=str_replace(".".$aImg[count($aImg)-1],".png",$xImg);
                
                if(!@file_exists($this->root."media/tmp/".$xImg) && $__sContent!="")
				{
                    
                    parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => $widthLo,
                            "new_height" => $heightLo,
                            "image" => "x.png",
                            "ratio" => $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);
                    
				}
                

                $imgUrl1=$images_dir.str_replace(" ","%20",$img1 ?? '');
                $imgUrl2=$images_dir.str_replace(" ","%20",$img2 ?? '');
                $xImgUrl=$images_dir.str_replace(" ","%20",$xImg ?? '');

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "lazyPicture",
                        "content" => [
                            [
                                "replace" => "url",
                                "content" => $imgUrl1
                            ],[
                                "replace" => "url2",
                                "content" => $imgUrl2
                            ],[
                                "replace" => "xImg",
                                "content" => $xImgUrl
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "id",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]  ,[
                                "replace" => "height",
                                "content" => $height
                            ]  ,[
                                "replace" => "width",
                                "content" => $width
                            ],[
                                "replace" => "description",
                                "content" => @$__aProperties["snippetPictureDescription"]
                            ]  
                        ]
                    ]
                ]);
				
				$sSnippet= $sSnippet;
				break;
                
            case "lazyOwlPicture":
				if(!@file_exists($this->root."media/picture/".$__sContent)|| $__sContent==""){
                    $__sContent="default.jpg";
                }

				if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }
                
				$images_dir = $this->defaultRootDir.'/media/tmp/';
				$aImg= explode(".",$__sContent ?? '');
				$img="";
				for($i=0;$i<(count($aImg)-1);$i++){
					if($i>=1)$img.=".";
					$img.=$aImg[$i];
				}
                $urlPart="";    
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];
                
                //IMG1
                $extension=strtolower($aImg[count($aImg)-1]);
                if($extension == "jpg"  && $this->webpMode==true)$extension = "webp";
				$img1=$img."_resized_".$__aProperties["snippetWidth"].$urlPart.".".$extension;
				$img1=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img1 ?? '');
				if(!@file_exists($this->root."media/tmp/".$img1) && $__sContent!="")
				{
					parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);
                    
				}
                list($width, $height, $type, $attr) = getimagesize($this->root."media/tmp/".$img1); 
                
                $widthLo = 768;
                $heightLo = round($height * 768 / $width ) ;
                
                //IMG2
				$img2=$img."_resized_".$widthLo."_".$heightLo.".".$extension;
				$img2=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img2 ?? '');
				if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
				{
					parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => $widthLo,
                            "new_height" => $heightLo,
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);
                    
				}

                $imgUrl1=$images_dir.str_replace(" ","%20",$img1 ?? '');
                $imgUrl2=$images_dir.str_replace(" ","%20",$img2 ?? '');

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "lazyOwlPicture",
                        "content" => [
                            [
                                "replace" => "url",
                                "content" => $imgUrl1
                            ],[
                                "replace" => "url2",
                                "content" => $imgUrl2
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "id",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ],[
                                "replace" => "height",
                                "content" => $height
                            ],[
                                "replace" => "width",
                                "content" => $width
                            ],[
                                "replace" => "description",
                                "content" => @$__aProperties["snippetPictureDescription"]
                            ]    
                        ]
                    ]
                ]);
				
				$sSnippet= $sSnippet;
				break;
			case "pictureOrEmpty":
				if(!@file_exists($this->root."media/picture/".$__sContent)|| $__sContent==""){
                    $__sContent="default.jpg";
                }
				
				
                if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }
                
				$images_dir = $this->defaultRootDir.'/media/tmp/';
				$aImg= explode(".",$__sContent ?? '');
				$img="";
				for($i=0;$i<(count($aImg)-1);$i++){
					$img.=$aImg[$i];
				}
                $urlPart="";    
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];
                
                $extension=strtolower($aImg[count($aImg)-1]);
                if($extension == "jpg" && $this->webpMode==true)$extension = "webp";
				$img.="_resized_".$__aProperties["snippetWidth"].$urlPart.".".$extension;
				$img=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img ?? '');
				$img2=$img;
				$img=$images_dir.str_replace(" ","%20",$img ?? '');
				
				if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
				{
					 parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);
				}

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "picture",
                        "content" => [
                            [
                                "replace" => "url",
                                "content" => $img
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "id",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]    
                        ]
                    ]
                ]);
				if($__sContent=="")$sSnippet="";
				$sSnippet= $sSnippet;
				break;
			
            case "pictureUrl":
				if(!@file_exists($this->root."media/picture/".$__sContent)|| $__sContent==""){
                    $__sContent="default.jpg";
                }				
				$images_dir = $this->defaultRootDir.'/media/tmp/';
                
				$aImg= explode(".",$__sContent ?? '');
				$img="";
				for($i=0;$i<(count($aImg)-1);$i++){
					if($i>=1)$img.=".";
					$img.=$aImg[$i];
				}
				if(@$__aProperties["snippetWidthOverride"]>=1)$__aProperties["snippetWidth"]=$__aProperties["snippetWidthOverride"];
                
                $urlPart="";    
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];
                $extension=strtolower($aImg[count($aImg)-1]);
                if($extension == "jpg"  && ($this->webpMode==true || @$__aProperties["snippetWebP"]==".webp"))$extension = "webp";
                //if($extension == "jpg"  && $this->webpMode==true )$extension = "webp";

                $img.="_resized_".$__aProperties["snippetWidth"].$urlPart.".".$extension;
				$img2=$img;
				$img=$images_dir.str_replace(" ","%20",$img ?? '');
	            if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }
				if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
				{
                    $newFileName=parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "webp" => @$__aProperties["snippetWebP"],
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"                            
                        ]
                    ]);
				}
                
				$sSnippet= $img;
				break;	
			 
			case "pictureUrlToJpg":
				if(!@file_exists($this->root."media/picture/".$__sContent)|| $__sContent==""){
                    $__sContent="default.jpg";
                }
				$images_dir = $this->defaultRootDir.'/media/tmp/';
				$aImg= explode(".",$__sContent ?? '');
				$img="";
				for($i=0;$i<(count($aImg)-1);$i++){
					$img.=$aImg[$i];
				}
				$urlPart="";    
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];
                
				$img.="_resized_".$__aProperties["snippetWidth"].$urlPart.".jpg";
				$img2=$img;
				$img=$images_dir.str_replace(" ","%20",$img ?? '');
                if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }
			
				if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
				{
                    parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "jpg"                            
                        ]
                    ]);	
				}
                
				$sSnippet= $img;
			break;			
                
			case "dropdown":

					if(@$__aProperties["snippetSelect"]==""){
						$select=$__aProperties["snippetTableName"].".id, ".$__aProperties["snippetTableName"].".".$__aProperties["snippetLanguage"].", ".$__aProperties["snippetTableName"].".".$__aProperties["snippetKnotName"];
					}else{
						$select=$__aProperties["snippetSelect"];
					}
					//Select database.
					$aMySelect= parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
                        "data" => [
                            "select" => $select,
                            "from" => $__aProperties["snippetTableName"],
                            "join" => $__aProperties["snippetJoin"],
                            "where" => @$__aProperties["snippetWhere"],
                            "order" => $__aProperties["snippetOrder"],
                            "limit" => ""
                        ]
                    ]);
				
					$sDropdown="";
					$isSelected="";
					
					if(isset($__aProperties["snippetFirstOptionText"])){
				      //Load template innerdropdown
					  $sDropdown = parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                            "data" => [
                                "inner" => "innerdropdown",
                                "content" => [
                                    [
                                        "replace" => "name",
                                        "content" => @$__aProperties["snippetFirstOptionText"]        
                                    ],[
                                        "replace" => "value",
                                        "content" => @$__aProperties["snippetFirstOptionValue"]
                                    ],[
                                        "replace" => "selected",
                                        "content" => $isSelected
                                    ]        
                                ]
                            ]
                        ]);
					}

					for( $i=0 ; $i < count($aMySelect) ; $i++ ){
					  $aDropdownContents="";
					  if($__sContent==$aMySelect[$i][$__aProperties["snippetKnotName"]]){
							$isSelected="selected";
					  }else{
							$isSelected="";
					  }
					  
					  //Load template innerdropdown
					  $sDropdown .= parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                            "data" => [
                                "inner" => "innerdropdown",
                                "content" => [
                                    [
                                        "replace" => "name",
                                        "content" => $aMySelect[$i][$__aProperties["snippetLanguage"]]        
                                    ],[
                                        "replace" => "value",
                                        "content" => $aMySelect[$i][$__aProperties["snippetKnotName"]]
                                    ],[
                                        "replace" => "selected",
                                        "content" => $isSelected
                                    ]        
                                ]
                            ]
                        ]);
					}
					
					//Load template dropdown
					$sSnippet = parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                            "data" => [
                                "inner" => "dropdown",
                                "content" => [
                                    [
                                        "replace" => "innerdropdown",
                                        "content" => $sDropdown            
                                    ],[
                                        "replace" => "name",
                                        "content" => $__aProperties["snippetFieldName"]                
                                    ],[
                                        "replace" => "props",
                                        "content" => $__aProperties["snippetProps"]                                
                                    ],[
                                        "replace" => "id",
                                        "content" => $__aProperties["snippetCssId"]
                                    ],[
                                        "replace" => "classes",
                                        "content" => $__aProperties["snippetCssClass"]
                                    ]            
                                ]
                            ]
                        ]);
					$sSnippet= $sSnippet;
				break;

            case "dropdown_inline":
                $separator=",";
                if(@$__aProperties["snippetSeparator"]!="")$separator=@$__aProperties["snippetSeparator"];

                $aSnippetContet="";//Table content
                $sDropdown="";
                if($__aProperties["snippetValue"]!=""){
                    $contArray=explode($separator,$__aProperties["snippetValue"]);

                }else{
                    $contArray=explode($separator,$__sContent);
                }

                for( $i=0 ; $i < count($contArray) ; $i++ ){
                    $aDropdownContents="";
                    $aDropdownData=explode("&amp;",$contArray[$i]);
                    $dropdownValue=$aDropdownData[0];
                    $dropdownOption=@$aDropdownData[1];
                    if($dropdownOption=="")$dropdownOption=$dropdownValue;
                    if($dropdownOption=="empty" )$dropdownOption="";

                    if($__sContent==$dropdownOption){
                        $isSelected="selected";
                    }else{
                        $isSelected="";
                    }
                    //Load Template
                    $sDropdown.=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                        "data" => [
                            "inner" => "innerdropdown",
                            "content" => [
                                [
                                    "replace" => "value",
                                    "content" => $dropdownOption
                                ],[
                                    "replace" => "name",
                                    "content" => $dropdownValue
                                ],[
                                    "replace" => "selected",
                                    "content" => $isSelected
                                ]
                            ]
                        ]
                    ]);
                }

                //Load Template
                $sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "dropdown",
                        "content" => [
                            [
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "innerdropdown",
                                "content" => $sDropdown
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "id",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]
                        ]
                    ]
                ]);

                $sSnippet= $sSnippet;
                break;

			case "multible":
                    //$separator=" ";
                    //if(isset($__aProperties["snippetSeparator"]))$separator=$__aProperties["snippetSeparator"] ;
					// Create language array for select statemet
					$snippetLanguage=explode(" ",$__aProperties["snippetLanguage"]);
					$langSelect="";
					for( $i=0 ; $i < count($snippetLanguage) ; $i++ ){
						 $langSelect.=$__aProperties["snippetTableName"].".".$snippetLanguage[$i].",";
					}
					//Select database.
					$aMySelect= parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
                        "data" => [
                            "select" => $__aProperties["snippetTableName"].".id, ".$langSelect.$__aProperties["snippetTableName"].".".$__aProperties["snippetKnotName"]." ".$__aProperties["snippetSelect"],
                            "from" => $__aProperties["snippetTableName"],
                            "join" => $__aProperties["snippetJoin"],
                            "where" => $__aProperties["snippetWhere"],
                            "order" => $__aProperties["snippetOrder"],
                            "limit" => $__aProperties["snippetLimit"]
                        ]
                    ]);
				
					$sDropdown="";
					$isSelected="";

					for( $i=0 ; $i < count($aMySelect) ; $i++ ){
					  $multiSelectArray=explode(" ",$__sContent);
					  $aDropdownContents="";
					  $isSelected="";
					  for( $iz=0 ; $iz < count($multiSelectArray) ; $iz++ ){
						  if($multiSelectArray[$iz]==$aMySelect[$i][$__aProperties["snippetKnotName"]]){ 
								$isSelected="selected";
						  }
					  }

					  $langContent="";
					  //Create content for multi select
					  for( $i2=0 ; $i2 < count($snippetLanguage) ; $i2++ ){
							 //$langContent.=$__aProperties["snippetTableName"].".".$snippetLanguage[$i2].",";
							 $langContent.=$aMySelect[$i][$snippetLanguage[$i2]]." ";
					  };
					
					  //Load template innerdropdown
					  $sDropdown .= parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                            "data" => [
                                "inner" => "innerdropdown",
                                "content" => [
                                    [
                                        "replace" => "name",
                                        "content" => $langContent        
                                    ],[
                                        "replace" => "value",
                                        "content" => $aMySelect[$i][$__aProperties["snippetKnotName"]]
                                    ],[
                                        "replace" => "selected",
                                        "content" => $isSelected
                                    ]        
                                ]
                            ]
                        ]);
					}
					
					//Load template dropdown
					$sSnippet = parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                            "data" => [
                                "inner" => "multiple",
                                "content" => [
                                    [
                                        "replace" => "innerdropdown",
                                        "content" => $sDropdown            
                                    ],[
                                        "replace" => "name",
                                        "content" => $__aProperties["snippetFieldName"]                
                                    ],[
                                        "replace" => "props",
                                        "content" => $__aProperties["snippetProps"]                                
                                    ],[
                                        "replace" => "showSelectedItems",
                                        "content" => $__aProperties["showSelectedItems"]                                
                                    ],[
                                        "replace" => "id",
                                        "content" => $__aProperties["snippetCssId"]
                                    ],[
                                        "replace" => "classes",
                                        "content" => $__aProperties["snippetCssClass"]
                                    ]                
                                ]
                            ]
                        ]);
					$sSnippet= $sSnippet;
				break;
			
			
			case "radio":

				$aSnippetContet="";//Table content 
				
				//Select database.
				$sSelect=$__aProperties["snippetTableName"].".id, ".$__aProperties["snippetTableName"].".".$__aProperties["snippetLanguage"].", ".$__aProperties["snippetTableName"].".".$__aProperties["snippetKnotName"];
				$sFrom=$__aProperties["snippetTableName"];
				$aMySelect= parent::mvc(["object" => "myDatabase","class" => "netpet\model\\np_database","method" => "select",
                    "data" => [
                        "select" => $sSelect,
                        "from" => $sFrom,
                        "join" => "",
                        "where" => "",
                        "order" => "id asc",
                        "limit" => ""
                    ]
                ]);
				$sRadio="";	

				for( $i=0 ; $i < count($aMySelect) ; $i++ ){
				  $aRadioContents="";

				  if($__sContent==$aMySelect[$i][$__aProperties["snippetKnotName"]]){
				  		$isChecked="checked";
				  }else{
					    $isChecked="";
				  }
				  //Load template innerdropdown
                  $sRadio .= parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                        "data" => [
                            "inner" => "radio",
                            "content" => [
                                [
                                    "replace" => "name",
                                    "content" => $__aProperties["snippetFieldName"],            
                                ],[
                                    "replace" => "id",
                                    "content" => $__aProperties["snippetCssId"].($i+1)       
                                ],[
                                    "replace" => "value",
                                    "content" => $aMySelect[$i][$__aProperties["snippetKnotName"]]
                                ],[
                                    "replace" => "selected",
                                    "content" => $isChecked
                                ],[
                                    "replace" => "label",
                                    "content" => $aMySelect[$i][$__aProperties["snippetLanguage"]]
                                ],[
                                    "replace" => "props",
                                    "content" => $__aProperties["snippetProps"]                                
                                ],[
                                    "replace" => "id",
                                    "content" => $__aProperties["snippetCssId"]
                                ],[
                                    "replace" => "classes",
                                    "content" => $__aProperties["snippetCssClass"]
                                ]        
                            ]
                        ]
                    ]);
				}

				$sSnippet= $sRadio;
				break;
			case "checkbox":

				  if($__sContent!="" && $__sContent!="0"){
				  		$isChecked="checked";
				  }else{
					    $isChecked="";
				  }
				  $sSnippet="";
				  //Load template innerdropdown
				  $sSnippet = parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                        "data" => [
                            "inner" => "checkbox",
                            "content" => [
                                [
                                    "replace" => "name",
                                    "content" => $__aProperties["snippetFieldName"]        
                                ],[
                                    "replace" => "value",
                                    "content" => $__aProperties["snippetValue"]
                                ],[
                                    "replace" => "props",
                                    "content" => $__aProperties["snippetProps"]                                
                                ],[
                                    "replace" => "id",
                                    "content" => $__aProperties["snippetCssId"]
                                ],[
                                    "replace" => "classes",
                                    "content" => $__aProperties["snippetCssClass"]
                                ],[
                                    "replace" => "selected",
                                    "content" => $isChecked
                                ]
                            ]
                        ]
                    ]);

				$sSnippet= @$sSnippet;
				break;
			case "upload":

				//Load Template
				$hideStart="";
				$hideEnd="";	
				if($__sContent=="") {
					$hideStart="<!--";
					$hideEnd="//-->";	
				}
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "upload",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "snippetImagePath",
                                "content" => $__sContent
                            ],[
                                "replace" => "hideStart",
                                "content" => $hideStart 
                            ],[
                                "replace" => "hideEnd",
                                "content" => $hideEnd
                            ],[
                                "replace" => "snippetMediaDir",
                                "content" => $this->snippetMediaDir
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]
                        ]
                    ]
                ]);
				$sSnippet= $sSnippet;
				break;
            case "frontendUpload":

                //Load Template

                    $date = date("Y-m-d H:i:s");
                    $nowTime=time();
                    $newFilename = $nowTime.str_replace("%","",str_replace("+","",urlencode($_FILES[$__aProperties["snippetFieldName"].""]['name'] ?? '')));
                    parent::mvc(["object" => "myUpload","class" => "netpet\model\\np_upload","method" => "save_file",
                                "data" => [
                                    "newName" => $newFilename,
                                    "fieldName" => $__aProperties["snippetFieldName"],
                                    "fileType" => "picture"
                                ]
                            ]);


                $sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "frontendUpload",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $newFilename . $__sContent
                            ],[
                                "replace" => "snippetImagePath",
                                "content" => $__sContent
                            ], [
                                "replace" => "snippetMediaDir",
                                "content" => $this->snippetMediaDir
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]
                        ]
                    ]
                ]);
                $sSnippet= $sSnippet;
                break;
			case "hidden":

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "hidden",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]  
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]  
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
				break;
			case "password":

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "password",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]  
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
				break;
			case "textarea":
                $maxlength="10000000000000000";
                if(@$__aProperties["maxlength"]>=1)$maxlength=$__aProperties["maxlength"];

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "textarea",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => @$__sContent
                            ],[
                                "replace" => "name",
                                "content" => @$__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => @$__aProperties["snippetProps"]
                            ],[
                                "replace" => "rows",
                                "content" => @$__aProperties["snippetRows"]
                            ],[
                                "replace" => "elementId",
                                "content" => @$__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => @$__aProperties["snippetCssClass"]
                            ],[
                                "replace" => "maxlength",
                                "content" => @$maxlength
                            ]
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
				break;
			case "dropdownQuantity":

				$aSnippetContet="";//Table content
				$sDropdown="";
				
				for( $i=$__aProperties["snippetMinInteger"] ; $i <= $__aProperties["snippetMaxInteger"] ; $i++ ){
					  $aDropdownContents="";
					  if($__sContent==$i){
							$isSelected="selected";
					  }else{
							$isSelected="";
					  }
					  //Load Template 
					  $sDropdown.=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                            "data" => [
                                "inner" => "innerdropdown",
                                "content" => [
                                    [
                                        "replace" => "value",
                                        "content" => $i
                                    ],[
                                        "replace" => "name",
                                        "content" => $i." ".@$__aProperties["attachedText"]
                                    ],[
                                        "replace" => "selected",
                                        "content" => $isSelected
                                    ]            
                                ]
                            ]
                      ]);
				}
				
				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "dropdown",
                        "content" => [
                            [
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "innerdropdown",
                                "content" => $sDropdown
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "id",
                                "content" => $__aProperties["snippetCssId"] 
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);

				$sSnippet= $sSnippet;
				break;
			case "dropdownFastQuantity":

				$aSnippetContet="";//Table content

				//Load Template 
				$sDropdown=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "innerFastQuant",
                        "content" => ""
                    ]
                ]);
				$sDropdown=str_replace("option value=\"".$__sContent."\"","option selected value=\"".$__sContent."\"",$sDropdown ?? '');

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "dropdown",
                        "content" => [
                            [
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "innerdropdown",
                                "content" => $sDropdown
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"] 
                            ],[
                                "replace" => "id",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);

				$sSnippet= $sSnippet;
				break;
			case "datedropdown":

				$aSnippetContet="";//Table content
				$sDropdown="";	
				
				for( $i=0 ; $i <= $__aProperties["snippetDuration"] ; $i++ ){
				  $aDropdownContents="";
				  $showMonth=mktime(0, 0, 0, date("m")+$i, date("d"),   date("Y"));
				  

				  if($__sContent==date("Y-m-01",$showMonth) || $__sContent==date("Y-m-31",$showMonth)){
						$isSelected="selected";
				  }else{
						$isSelected="";
				  }

				  if($__aProperties["snippetDayOfMonth"]=="first"){
				  	$myDateValue=date("Y-m-01",$showMonth);
				  }else{
					$myDateValue=date("Y-m-31",$showMonth) ;
				  }
				  
				  $sDropdown.=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                            "data" => [
                                "inner" => "innerdropdown",
                                "content" => [
                                    [
                                        "replace" => "value",
                                        "content" => $myDateValue
                                    ],[
                                        "replace" => "name",
                                        "content" => date("n. Y ",$showMonth)
                                    ],[
                                        "replace" => "selected",
                                        "content" => $isSelected
                                    ]        
                                ]
                            ]
                      ]);

				}
				
				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "dropdown",
                        "content" => [
                            [
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "innerdropdown",
                                "content" => $sDropdown
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "id",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);
				$sSnippet= $sSnippet;
				break;
			case "wysiwyg":

				//Load Template 
				$sSnippet=parent::mvc(["object" => "myFormSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "wysiwyg",
                        "content" => [
                            [
                                "replace" => "value",
                                "content" => $__sContent
                            ],[
                                "replace" => "name",
                                "content" => $__aProperties["snippetFieldName"]
                            ],[
                                "replace" => "props",
                                "content" => $__aProperties["snippetProps"]
                            ],[
                                "replace" => "rows",
                                "content" => $__aProperties["snippetRows"]
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetCssId"]
                            ],[
                                "replace" => "classes",
                                "content" => $__aProperties["snippetCssClass"]
                            ]            
                        ]
                    ]
                ]);
				
			  	$sSnippet= $sSnippet;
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