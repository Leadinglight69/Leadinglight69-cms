<?php
/********************************************************************************
 * @File name: css_list.php
 * @Description: Websites for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (24.08.2023)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

//Load Netpet MVC Framework.
$netpetDir=realpath(dirname(__FILE__))."/../netpet";
include($netpetDir."/mvc.php");

//Load View Layer
$job = $netpet->variable(["name" => "cssJob","default" => "","integer" => false,"session" => false,"cookie" => false],@$_GET["job"],@$_POST["job"]);
$netpet->mvc(["object" => "CssList","class" => "netpet\controler\\np_css_list",
    "construct" => [
        "job" =>  $job
    ]
]);