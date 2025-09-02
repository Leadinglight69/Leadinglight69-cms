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

//Autoload for classes.
function netpet_autoloader($class) {
    global $netpetDir;
    $aClass = explode("\\",$class ?? '');
    if(count($aClass)>1){
        $class = str_replace("\\","/",$class ?? '');
        require_once realpath(dirname(__FILE__))."/../".$class.'.class.php';
    }else{
        require_once $netpetDir.'/'.$class.'.class.php';
    }
}
spl_autoload_register('netpet_autoloader');

//Declare config class.
$netpet=new \netpet\core\np_config();

//Sessions
if(isset($_SERVER['HTTP_HOST'])){
    session_set_cookie_params([
        'lifetime' => $netpet->sessionMinutes,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => $netpet->session_secure,
        'httponly' => $netpet->session_httponly,
        'samesite' => $netpet->session_samesite
    ]);

    if(!isset($cache)){
        $cache=false;
    }

    if($cache==false){
        @session_cache_limiter('nocache');
    }else{
        @session_cache_limiter('private');
    }


    session_start();
}

//Error Log.
if($netpet->errorLog == true){	
	ini_set('error_reporting', E_ALL ^ E_DEPRECATED);
	error_reporting(E_ALL);
	ini_set('log_errors',TRUE);
	ini_set('html_errors',TRUE);//False
	//$date =date('Y-m-d-H-i-s');
	$date =date('Y-m-d');
	ini_set('error_log',$netpet->root.'media/log/error_'.$date.".txt");
	ini_set('display_errors',TRUE);//False
}