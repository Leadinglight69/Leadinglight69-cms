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

namespace netpet\model;
class np_resize_image extends \netpet\core\np_config {

var $image_to_resize;
var $new_width;
var $new_height;
var $new_factor_height;
var $new_factor_width;
var $absolut_dir;
var $ratio;
var $new_image_name;
var $save_folder;
var $extensions;


//Constructor	
public function __construct($__data="" , $__value=""){
	
	//Call extended np_config Class.
	parent::__construct();

}
public function resizeAndCache($data, $__value="")
{
    $new_width=$data["new_width"];
    $new_height=$data["new_height"];
    $webp=@$data["webp"];
    //print_r($data);

    $image =($data["image"]);
    $ratio=$data["ratio"];
    $this->extensions=$data["extensions"];
                            
    // Folder where the (original) images are located with trailing slash at the end
    $images_dir = $this->root.'media/picture/';
    $tmp_dir = $this->root.'media/tmp/';
  
	/* Default Image */
    if(!@file_exists($images_dir.$image) or $image =="")
    {
            $image="default.jpg";
            //$image="";
    }	
    $img="";
    
    //Image name without extension
    $imageName=explode(".",$image);
    for($i=0;$i<(count($imageName)-1);$i++){
        if($i>=1)$img.=".";
        $img.=$imageName[$i];
    }
	$imageName=$img;

    if($new_width <= 1 || $new_width >= 10000){
        $new_width=300;
    }

    if($data["image"]!=""){ 
        $this->resize([
            "new_width" => $new_width,
            "new_height" => $new_height,
            "webp" => $webp,
            "image_to_resize" => $images_dir.$image,
            "ratio" => "$ratio",
            "save_folder" => $tmp_dir,
            "new_image_name" => $imageName
        ]);
    }

}
public function resize($data, $__value="")
{
    $this->new_width=$data["new_width"];
    $this->new_height=$data["new_height"];
    $check_height=$data["new_height"];
    $webp=$data["webp"];

    $this->ratio=$data["ratio"];
    $this->save_folder=stripslashes($data["save_folder"] ?? '');
    $this->new_image_name=$data["new_image_name"];

    $this->image_to_resize=stripslashes($data["image_to_resize"] ?? '');

    if(file_exists($this->image_to_resize) )
    {
        $info = GetImageSize($this->image_to_resize);
        if(!empty($info)){

            $width = $info[0];
            $height = $info[1];
            $mime = $info['mime'];

            $dst_x=0;
            $dst_y=0;  
            $src_x=0; 
            $src_y=0; 

            if ($this->new_width>0){

                $factor = (float)$this->new_width / (float)$width;
                if($this->new_height < 1 or $this->ratio=="no")$this->new_height=round($factor * $height);
                $this->new_factor_height = round($factor * $height);
                $difference= round($this->new_factor_height / 2) - round($this->new_height/2);
                $this->new_factor_width=$this->new_width;
                $dst_x=0;
                $dst_y=-$difference;  
                $src_x=0; 
                $src_y=0; 

                if ($this->new_height > $this->new_factor_height){
                    $factor = (float)$this->new_height / (float)$height;
                    $this->new_factor_height = round($factor * $height);
                    $this->new_factor_width=round($factor * $width);
                    $differenceV= round($this->new_factor_width / 2) - round($this->new_width/2);
                    $dst_x=-$differenceV;
                    $dst_y=0;
                    $src_x=0; 
                    $src_y=0;
                }

                // What sort of image?
                $type = substr(strrchr($mime, '/'), 1);

                switch ($type)
                {
                case 'jpeg':
                    $image_create_func = 'ImageCreateFromJPEG';
                    $image_save_func = 'ImageJPEG';
                    $new_image_ext = 'jpg';
                    if($this->webpMode==true || $webp == ".webp")$image_save_func = 'imagewebp';//WEBP BETA
                    if($this->webpMode==true || $webp == ".webp")$new_image_ext = 'webp';//WEBP BETA
                    //if($this->webpMode==true)$image_save_func = 'imagewebp';//WEBP BETA
                    //if($this->webpMode==true)$new_image_ext = 'webp';//WEBP BETA
                    break;

                case 'png':
                    $image_create_func = 'ImageCreateFromPNG';
                    $image_save_func = 'ImagePNG';
                    $new_image_ext = 'png';
                    if($this->webpMode==true || $webp == ".webp")$image_save_func = 'imagewebp';//WEBP BETA
                    if($this->webpMode==true || $webp == ".webp")$new_image_ext = 'webp';//WEBP BETA
                    break;

                case 'bmp':
                    $image_create_func = 'ImageCreateFromBMP';
                    $image_save_func = 'ImageBMP';
                    $new_image_ext = 'bmp';
                    break;

                case 'gif':
                    $image_create_func = 'ImageCreateFromGIF';
                    $image_save_func = 'ImageGIF';
                    $new_image_ext = 'gif';
                    break;

                case 'vnd.wap.wbmp':
                    $image_create_func = 'ImageCreateFromWBMP';
                    $image_save_func = 'ImageWBMP';
                    $new_image_ext = 'bmp';
                    break;

                case 'xbm':
                    $image_create_func = 'ImageCreateFromXBM';
                    $image_save_func = 'ImageXBM';
                    $new_image_ext = 'xbm';
                    break;
                        
                case 'webp':
                    $image_create_func = 'imagecreatefromwebp';
                    $image_save_func = 'imagewebp';
                    $new_image_ext = 'webp';
                    break;

                default:
                    $image_create_func = 'ImageCreateFromJPEG';
                    $image_save_func = 'ImageJPEG';
                    $new_image_ext = 'jpg';
                }

                //NAME
                $urlPart="";    
                if($check_height > 1)$urlPart="_".$this->new_height;
                if($this->extensions=="jpg"){
                    $image_save_func = 'ImageJPEG';
                    $new_image_ext = 'jpg';
                }
                $new_name = $this->new_image_name.'_resized_'.$this->new_width.$urlPart.'.'.$new_image_ext;
                $save_path = $this->save_folder.$new_name;

                if(!@file_exists($save_path))
                {
                    // New Image
                    $image_c = ImageCreateTrueColor(round($this->new_width), round($this->new_height));
                    $new_image = $image_create_func($this->image_to_resize);

                    $transparent = imagecolorallocatealpha($image_c, 0, 0, 0, 127); 
                    imagefill($image_c, 0, 0, $transparent);
                    imagesavealpha($image_c, true); 

                    ImageCopyResampled($image_c, $new_image, $dst_x, $dst_y, $src_x, $src_y, $this->new_factor_width, $this->new_factor_height, $width, $height);
                    if($this->new_width > 1920){
                        //Hi Res
                        if($new_image_ext=="jpg")$process = $image_save_func($image_c, $save_path, $this->jpgQualityHiRes);
                        if($new_image_ext=="webp")$process = $image_save_func($image_c, $save_path, $this->webpQualityHiRes);
                    }else{
                        //Low res
                        if($new_image_ext=="jpg")$process = $image_save_func($image_c, $save_path, $this->jpgQuality);
                        if($new_image_ext=="webp")$process = $image_save_func($image_c, $save_path, $this->webpQuality);
                    }
                    if($new_image_ext!="jpg" && $new_image_ext!="webp")$process = $image_save_func($image_c, $save_path);

                }
                return array('result' => @$process, 'new_file_path' => $save_path, 'mimme' => $mime);
                imagedestroy($image_c);
            } 
        }    
    }
}

	function new_thumb_name($filename)
	{
	$string = trim($filename ?? '');
	$string = strtolower($string);
	$string = trim(ereg_replace("[^ A-Za-z0-9_]", " ", $string ?? ''));
	$string = ereg_replace("[ tnr]+", "_", $string ?? '');
	$string = str_replace(" ", '_', $string ?? '');
	$string = ereg_replace("[ _]+", "_", $string ?? '');

	return $string;
	}
}
?>