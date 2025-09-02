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
class np_control_password extends \netpet\core\np_config{

    // Declare Variables
    private $prefix = "settings";
    private $template = "password.html";
    private $wait = "-60 minutes";//-60 minutes, -1 second
    private $HTML;
    private $userData;
    private $allUserData;

    // Constructor
    public function __construct($data, $__value){

        //Call extended np_config Class.
        parent::__construct();

        //Call Methods
        self::viewInit(); //Load View Layer
        self::userInit();
        self::templateInit();
        self::output();
    }

    public function viewInit():void{
        //Load View Layer
        parent::mvc(["object" => $this->prefix."View", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/".$this->template,
                "outer" => "index",
                "inner" => "edit,thanx,email_error,password_error"
            ]
        ]);
        //Load Mail View Layer
        parent::mvc(["object" => $this->prefix."Mail", "class" => "netpet\core\\np_view",
            "construct" => [
                "file" => "template/password_mail.html",
                "outer" => "view",
                "inner" => "mail"
            ]
        ]);
    }

    public function userInit():void{
        //Load Login Controller
        parent::mvc(["object" => "myLogin", "class" => "netpet\core\\np_control_login_status", "construct" => ["rightId" => 2]]);
        //parent::mvc(["object" => "myLogin","class" => "netpet\core\\np_control_login","method" => "killIfDeny"]);
        $this->userData = parent::mvc(["object" => "myLogin", "class" => "netpet\core\\np_control_login", "method" => "userData"]);
        /*$this->allUserData = parent::mvc(["object" => "myUserDatabase", "class" => "netpet\model\\np_database", "method" => "select",
            "data" => [
                "select" => "*",
                "from" => "user",
                "join" => "",
                "where" => "user.id = " . $this->userData[0]["userID"],
                "order" => "user.id ASC",
                "limit" => 1
            ]
        ]);
        print_r( $this->allUserData);*/
    }

    public function templateInit():void{

        //Vars
        $email = parent::variable(["name" => "email","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["email_reset"]);
        $newPassword = parent::variable(["name" => "newpassword","default" => "","integer" => false,"session" => false,"cookie" => false],@$_POST["newpassword_reset"]);
        $action = parent::variable(["name" => "action","default" => "void","integer" => false,"session" => false,"cookie" => false],@$_POST["action"]);

        //Validate Mail
        $a_email_partials = explode("@",$email ?? '');
        $a_email_partials = explode(".",@$a_email_partials[1] ?? '');
        $email_validate = @$a_email_partials[1];
        $email_error="";
        if($action=="save" && $email_validate==""){
            $email_error = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                "data" => [
                    "inner" => "email_error",
                    "content" => ""
                ]
            ]);
        }

        //Validate Password
        $password_error="";
        $passwortLength = strlen($newPassword);
        if($action=="save" && $passwortLength <= 9){
            $password_error = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                "data" => [
                    "inner" => "password_error",
                    "content" => ""
                ]
            ]);
        }

        //If Errors
        if($action=="save" && ($email_validate=="" || $passwortLength <= 9)) {
            $action = "void";
        }

        switch ($action) {
            case "void":

                //Formular Template
                $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                    "data" => [
                        "inner" => "edit",
                        "content" => [
                            [
                                "replace" => "email",
                                "content" => $email,
                                "properties" => ["snippetFieldName" => "email_reset","snippetType" => "input","snippetCssId" => "","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                            ],[
                                "replace" => "new_password",
                                "content" => $newPassword,
                                "properties" => ["snippetFieldName" => "newpassword_reset","snippetType" => "password","snippetCssId" => "","snippetCssClass" => "myInput","snippetClass" => "netpet\snippets\\np_snippet_form"]
                            ],[
                                "replace" => "password_error",
                                "content" => $password_error,
                            ],[
                                "replace" => "email_error",
                                "content" => $email_error,
                            ]
                        ]
                    ]
                ]);
                break;
                case "save":

                    //Check if New Passwort was Set the Last 60 Minutes
                    $Date = date("Y-m-d H:i:s",time());
                    $duration2wait = date('Y-m-d H:i:s', strtotime($Date.' '.$this->wait));
                    $aWait = parent::mvc(["object" => "myListDatabase", "class" => "netpet\model\\np_database", "method" => "select",
                        "data" => [
                            "select" => "updatetime",
                            "from" => "passwords",
                            "join" => "",
                            "where" => "updatetime >='".$duration2wait."'",
                            "order" => "",
                            "limit" => "1"
                        ]
                    ]);

                    //Check if User exists
                    $mailExists = parent::mvc(["object" => "myListDatabase", "class" => "netpet\model\\np_database", "method" => "select",
                        "data" => [
                            "select" => "email,id",
                            "from" => "user",
                            "join" => "",
                            "where" => "rights = 2 AND email='".$email."'",
                            "order" => "",
                            "limit" => "1"
                        ]
                    ]);

                    //Save new Password if User Exists and Time to Wait is OK
                    if(@$mailExists[0]["email"]!="" && count($aWait)==0){
                        $hash = md5(time().$this->salt);
                        parent::mvc(["object" => "myEditDatabase","class" => "netpet\model\\np_database", "method" => "save",
                            "data" => [
                                "to" => "passwords",
                                "where" => "email = '".$email."'",
                                "data" => [
                                    ["tableField"=>"email","value" => $email],
                                    ["tableField"=>"new_password","value" => $newPassword],
                                    ["tableField"=>"typ","value" => "forgot_password"],
                                    ["tableField"=>"user_id","value" => $mailExists[0]["id"]],
                                    ["tableField"=>"hash","value" => $hash]
                                ]
                            ]
                        ]);
                        // Load Mail Template
                        $mail = parent::mvc(["object" => $this->prefix."Mail","class" => "netpet\core\\np_view","method" => "template",
                            "data" => [
                                "inner" => "mail",
                                "content" => [
                                    ["replace"=>"link","content" => $this->domain."/?h=".$hash]
                                ]
                            ]
                        ]);

                        //Send Mail
                        parent::mvc(["object" => "password_mail","class" => "netpet\model\\np_mail_smtp","construct" => [
                            "Subject" => "Passwort von Werkbank neu setzen",
                            "Body" => $mail ,
                            "AddAddress" => $email,
                        ]]);
                        parent::mvc(["object" => "password_mail","class" => "np_mail_smtp","method" => "send","data" => ""]);

                    }

                    // Load Template
                    $this->HTML = parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "template",
                        "data" => [
                            "inner" => "thanx",
                            "content" => ""
                        ]
                    ]);

                break;
        }
    }

    public function output($__data="" , $__value="" ):void{
        //Output View Layer
        parent::mvc(["object" => $this->prefix."View","class" => "netpet\core\\np_view","method" => "output",
            "data" => [
                "type" => "echo",
                "content" => [
                    [
                        "replace" => "content",
                        "content" => $this->HTML
                    ]
                ]
            ]
        ]);
    }

}