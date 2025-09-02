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
class np_text_image  extends \netpet\core\np_config
{
	
	//Constructor
	public function __construct($__data="" , $__view=""){
		
		//Call extended np_config Class to read it�s variables.
		parent::__construct();

	}

	
	public function create($data , $__view="")
	{
		//Set Vars
		$__sImage=stripslashes($data["image"]);
		$__sText=stripslashes($data["text"]);
		$__sFont=stripslashes($data["font"]);
		$__sFontColor=stripslashes($data["fontColor"]);
		$__sFontSize=stripslashes($data["fontSize"]);
		$__iX=stripslashes($data["x"]);
		$__iY=stripslashes($data["y"]);
		$__sSaveTo=stripslashes($data["saveTo"]);
		$__sJpgQuality=$data["jpgQuality"];
		$__bWrite=stripslashes($data["write"]);
		if($__bWrite=="")$__bWrite=false;
		
		if (!file_exists($__sSaveTo)||$__bWrite==true) {
		   // *** Create the image resource ***
		   $image = imagecreatefrompng($__sImage);
		   $font = $__sFont;
		
		   $clr_white_hex = $this->hex2RGB($__sFontColor);
		   $clr_white = ImageColorAllocate($image, $clr_white_hex["red"], $clr_white_hex["green"], $clr_white_hex["blue"]);
		   imagettftext ($image, $__sFontSize, 0, $__iX, $__iY, $clr_white,$font,$__sText);
	
		   // *** Return the newly created image ***
		   return imagepng($image,$__sSaveTo);
		   
			// *** Just in case... ***
		   imagedestroy($image);
		}
	}
	
	private function hex2RGB($hexStr, $returnAsString = false, $seperator = ',') {
		 $hexStr = preg_replace("/[^0-9A-Fa-f]/", '', $hexStr); // Gets a proper hex string
		 $rgbArray = array();
		 $colorVal = hexdec($hexStr);
		 $rgbArray['red'] = 0xFF & ($colorVal >> 0x10);
		 $rgbArray['green'] = 0xFF & ($colorVal >> 0x8);
		 $rgbArray['blue'] = 0xFF & $colorVal;
		 return $returnAsString ? implode($seperator, $rgbArray) : $rgbArray; // returns the rgb string or the associative array
	 } 


}
?>