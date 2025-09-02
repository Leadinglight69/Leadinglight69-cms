<?php
/********************************************************************************
 * @File name: picture.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (10.08.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

//Load Netpet MVC Framework.
$netpetDir=realpath(dirname(__FILE__))."/../netpet";
include($netpetDir."/mvc.php");

//Load Login Controller
$netpet->mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 1]]);
$netpet->mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);
$file = $netpet->variable(["name" => "file","default" => "","integer" => false,"session" => false,"cookie" => false],@$_GET["file"]);
$fileUrl="../media/picture/".$file; //this can also be a url
if(file_exists($fileUrl)){
    $size = getimagesize($fileUrl);
    header('Content-Type:'.$size['mime']);
    header('Content-Length: ' . filesize($fileUrl));
    readfile($fileUrl);
}else{
    echo "No File found!";
}