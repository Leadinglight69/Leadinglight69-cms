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
class np_mail_smtp extends \netpet\core\np_config {

	private $AddAddress = ''; 
	private $Subject = ''; 
	private $Body = 'Hi! \n\n Body was empty. :(';
    private $mail;

	public function __construct($data , $__view="") {

		//Call extended np_config Class to read it´s variables.
		parent::__construct();
        
        //Vars
        if(@$data["AddAddress"]!=""){$this->AddAddress=@$data["AddAddress"];}
        if(@$data["Subject"]!=""){$this->Subject=@$data["Subject"];}
        if(@$data["Body"]!=""){$this->Body=@$data["Body"];}

        require_once('Email.class.php');
        $this->mail = new Email($this->email_host, $this->email_port);
        $this->mail->setProtocol(Email::TLS);
        $this->mail->setLogin($this->email_username, $this->email_password);
        $this->mail->addTo($this->AddAddress, $this->AddAddress);//Email, Name
        $this->mail->setFrom($this->email_sender, $this->email_fromname);
        $this->mail->setSubject($this->Subject);
        $this->mail->setHtmlMessage($this->Body);
	}
	
	public function send($data , $__view="") {
        if($this->mail->send()){
            return "GESENDET";
        } else {
            return "NICHT GESENDET";
        }
	}

}
?>