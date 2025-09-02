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
class np_snippet_widget extends \netpet\core\np_config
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
		$this->innerHTML="responsivePicture,wysiwyg,textarea";
		
        //Load View Layer
        $this->snippetPath=$this->root."/netpet/snippets";
        $this->snippetMediaDir=$this->defaultRootDir."/media";
        parent::mvc(["object" => "myWidgetSnippets","class" => "netpet\core\\np_view",
            "construct" => [
                "file" => $this->snippetPath."/widget.html",
                "outer" => "snippet",
                "inner" => $this->innerHTML
            ]
        ]);
	}
		
	// Snippets	
	public function snippet($data , $__value=""):mixed{

		$__sContent=$data["content"];
		$__aProperties=$data["properties"];


		switch ($__aProperties["snippetType"]) {
            case "responsivePicture":
                //echo ($__sContent);
                if(!@file_exists($this->root."media/picture/".$__sContent)|| $__sContent==""){
                    $__sContent="default.jpg";
                }

                if(isset($__aProperties["snippetCrop"])){
                    $snippetCrop = $__aProperties["snippetCrop"];
                }else{
                    $snippetCrop = true;
                }

                $images_dir = $this->defaultRootDir.'/media/tmp/';
                $aImg=explode(".",$__sContent);
                $aAlt=explode("_",$aImg[0]);
                $alt="";
                for($i = 1; $i<count($aAlt);$i++){
                    if($i!=1)$alt.= " ";
                    $alt.= $aAlt[$i];
                }
                $alt = str_replace("-"," ",$alt ?? '');

                //100x1
                $img="";
                for($i=0;$i<(count($aImg)-1);$i++){
                    if($i>=1)$img.=".";
                    $img.=$aImg[$i];
                }
                $urlPart="";
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];
                $extension=strtolower($aImg[count($aImg)-1]);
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
                            "webp" => "",
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"
                        ]
                    ]);
                }
                list($width, $height, $type, $attr) = getimagesize($this->root."media/tmp/".$img2);

                //100x1.webp
                $img_webp="";
                for($i=0;$i<(count($aImg)-1);$i++){
                    if($i>=1)$img_webp.=".";
                    $img_webp.=$aImg[$i];
                }
                $urlPart="";
                if(@$__aProperties["snippetHeight"] > 1)$urlPart="_".$__aProperties["snippetHeight"];
                $extension="webp";
                $img_webp.="_resized_".$__aProperties["snippetWidth"].$urlPart.".".$extension;
                $img_webp=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img_webp ?? '');
                $img_webp2=$img_webp;
                $img_webp=$images_dir.str_replace(" ","%20",$img_webp ?? '');
                if(!@file_exists($this->root."media/tmp/".$img_webp2) && $__sContent!="")
                {
                    parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$__aProperties["snippetWidth"],
                            "new_height" => @$__aProperties["snippetHeight"],
                            "webp" => ".webp",
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"
                        ]
                    ]);
                }

                //200x2.webp
                $img_retina_webp="";
                for($i=0;$i<(count($aImg)-1);$i++){
                    if($i>=1)$img_retina_webp.=".";
                    $img_retina_webp.=$aImg[$i];
                }
                $urlPart="";
                $imgWidth=@$__aProperties["snippetWidth"];
                $imgHeight=@$__aProperties["snippetHeight"];
                $nW = $imgWidth*2;
                $nH = "";
                if(@$imgHeight > 1)$nH = round($imgHeight*$nW/$imgWidth);
                if(@$imgHeight > 1)$urlPart="_".$nH;
                $extension="webp";
                $img_retina_webp.="_resized_".$nW.$urlPart.".".$extension;
                $img_retina_webp=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img_retina_webp ?? '');
                $img2=$img_retina_webp;
                $img_retina_webp=$images_dir.str_replace(" ","%20",$img_retina_webp ?? '');
                if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
                {
                    parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$nW,
                            "new_height" => @$nH,
                            "webp" => ".webp",
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"
                        ]
                    ]);
                }

                //200x2
                $img_retina="";
                for($i=0;$i<(count($aImg)-1);$i++){
                    if($i>=1)$img_retina.=".";
                    $img_retina.=$aImg[$i];
                }
                $urlPart="";
                $imgWidth=@$__aProperties["snippetWidth"];
                $imgHeight=@$__aProperties["snippetHeight"];
                $nW = $imgWidth*2;
                $nH = "";
                if(@$imgHeight > 1)$nH = round($imgHeight*$nW/$imgWidth);
                if(@$imgHeight > 1)$urlPart="_".$nH;
                $extension=strtolower($aImg[count($aImg)-1]);
                $img_retina.="_resized_".$nW.$urlPart.".".$extension;
                $img_retina=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img_retina ?? '');
                $img2=$img_retina;
                $img_retina=$images_dir.str_replace(" ","%20",$img_retina ?? '');
                if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
                {
                    parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$nW,
                            "new_height" => @$nH,
                            "webp" => "",
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"
                        ]
                    ]);
                }

                //768x1
                $img_mobile="";
                for($i=0;$i<(count($aImg)-1);$i++){
                    if($i>=1)$img_mobile.=".";
                    $img_mobile.=$aImg[$i];
                }
                $urlPart="";
                $imgWidth=@$__aProperties["snippetWidth"];
                $imgHeight=@$__aProperties["snippetHeight"];
                $nW = 768;
                $nH = "";
                if(@$imgHeight > 1)$nH = round($imgHeight*$nW/$imgWidth);
                if(@$imgHeight > 1)$urlPart="_".$nH;
                $extension=strtolower($aImg[count($aImg)-1]);
                $img_mobile.="_resized_".$nW.$urlPart.".".$extension;
                $img_mobile=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img_mobile ?? '');
                $img2=$img_mobile;
                $img_mobile=$images_dir.str_replace(" ","%20",$img_mobile ?? '');
                if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
                {
                    parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$nW,
                            "new_height" => @$nH,
                            "webp" => "",
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"
                        ]
                    ]);
                }

                //768x1.webp
                $img_mobile_webp="";
                for($i=0;$i<(count($aImg)-1);$i++){
                    if($i>=1)$img_mobile_webp.=".";
                    $img_mobile_webp.=$aImg[$i];
                }
                $urlPart="";
                $imgWidth=@$__aProperties["snippetWidth"];
                $imgHeight=@$__aProperties["snippetHeight"];
                $nW = 768;
                $nH = "";
                if(@$imgHeight > 1)$nH = round($imgHeight*$nW/$imgWidth);
                if(@$imgHeight > 1)$urlPart="_".$nH;
                $extension="webp";
                $img_mobile_webp.="_resized_".$nW.$urlPart.".".$extension;
                $img_mobile_webp=str_replace(".".$aImg[count($aImg)-1],".".$extension,$img_mobile_webp ?? '');
                $img2=$img_mobile_webp;
                $img_mobile_webp=$images_dir.str_replace(" ","%20",$img_mobile_webp ?? '');
                if(!@file_exists($this->root."media/tmp/".$img2) && $__sContent!="")
                {
                    parent::mvc(["object" => "myPicture","class" => "netpet\model\\np_resize_image","method" => "resizeAndCache",
                        "data" => [
                            "new_width" => @$nW,
                            "new_height" => @$nH,
                            "webp" => ".webp",
                            "image" => $__sContent,
                            "ratio" => $snippetCrop,
                            "extensions" => "all"
                        ]
                    ]);
                }

                //Load Template
                $sSnippet=parent::mvc(["object" => "myWidgetSnippets","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "responsivePicture",
                        "content" => [
                            [
                                "replace" => "100",
                                "content" => $img
                            ],[
                                "replace" => "200",
                                "content" => $img_retina
                            ],[
                                "replace" => "100.webp",
                                "content" => $img_webp
                            ],[
                                "replace" => "100_default",
                                "content" => $img
                            ],[
                                "replace" => "200.webp",
                                "content" => $img_retina_webp
                            ],[
                                "replace" => "768px",
                                "content" => $img_mobile
                            ],[
                                "replace" => "768px.webp",
                                "content" => $img_mobile_webp
                            ],[
                                "replace" => "width",
                                "content" => $width
                            ],[
                                "replace" => "height",
                                "content" => $height
                            ],[
                                "replace" => "alt",
                                "content" => $alt
                            ]
                        ]
                    ]
                ]);

                $sSnippet= $sSnippet;
                break;

            case "wysiwyg":

                //Load Template
                $sSnippet=parent::mvc(["object" => "myWidgetSnippets","class" => "netpet\core\\np_view","method" => "template",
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
                                "replace" => "rows",
                                "content" => 7
                            ],[
                                "replace" => "elementId",
                                "content" => $__aProperties["snippetFieldName"]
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
                $sSnippet=parent::mvc(["object" => "myWidgetSnippets","class" => "netpet\core\\np_view","method" => "template",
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
                                "content" => 7
                            ],[
                                "replace" => "elementId",
                                "content" => @$__aProperties["snippetFieldName"]
                            ]
                        ]
                    ]
                ]);

                $sSnippet= $sSnippet;
                break;
            case "text":
                $sSnippet= $__sContent;
                break;
            case "htmlEntitiesDecode":
                $sSnippet= html_entity_decode($__sContent);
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