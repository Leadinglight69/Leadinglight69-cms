<?php
/********************************************************************************
 * @File name: language.php
 * @Description: Language Switch for W-MM Admin.
 *
 * @Software: WMM-Admin 1.0 or higher
 * @Version of this code: 1.0 (26.07.2022)
 * @Author: Wolfgang Mundigler <www.w-mm.at>
 * @Copyright 2022: Witzger Management & Marketing GmbH
 ********************************************************************************/

//Load Netpet MVC Framework.
$netpetDir=realpath(dirname(__FILE__))."/../netpet";
include($netpetDir."/mvc.php");

//Load View Layer
$language = $netpet->variable(["name" => "language","default" => "de","integer" => false,"session" => true,"cookie" => false],@$_POST["language"]);
$action = $netpet->variable(["name" => "langAction","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["langAction"]);
$netpet->mvc(["object" => "User","class" => "netpet\controler\\np_language",
    "construct" => [
        "language" =>  $language,
        "action" =>  $action,
    ]
]);