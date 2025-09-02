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
class np_control_cache extends \netpet\core\np_config
{
	//Vars
	
	//Constructor
	public function __construct($data , $__view){
		//Call extended np_config Class to read it's variables.
		parent::__construct();
	}

	public function save_page($__data="" , $__view=""):void{
        $filename = '../media/cache/'.$__data["id"].".html";
        $myfile = fopen($filename, "w") or die("Unable to open file!");
        fwrite($myfile, $__data["page"]);
        fclose($myfile);
	}

    public function get_page($__data="" , $__view=""):string{
        $filename = '../media/cache/'.$__data["id"].".html";
        $page="";
        if(file_exists($filename)){
            $page = file_get_contents($filename);
        }
        return $page;
    }

    public function flush_cache($__data="" , $__view=""):string{
        $path = '../media/cache/';
        $count=0;
        //überprüfen ob das Verzeichnis überhaupt existiert
        if (is_dir($path)) {
            //Ordner öffnen zur weiteren Bearbeitung
            if ($dh = opendir($path)) {
                //Schleife, bis alle Files im Verzeichnis ausgelesen wurden
                while (($file = readdir($dh)) !== false) {
                    //Oft werden auch die Standardordner . und .. ausgelesen, diese sollen ignoriert werden
                    if ($file!="." AND $file !=".." AND $file !=".htaccess") {
                        //Files vom Server entfernen
                        unlink($path.$file);
                        $count++;
                    }
                }
                //geöffnetes Verzeichnis wieder schließen
                closedir($dh);
            }
        }

        return "($count Seiten gelöscht und Sitemap aktualisiert)";
    }

    public function count_cache($__data="" , $__view=""):string{
        $path = '../media/cache/';
        $count=0;
        //überprüfen ob das Verzeichnis überhaupt existiert
        if (is_dir($path)) {
            //Ordner öffnen zur weiteren Bearbeitung
            if ($dh = opendir($path)) {
                //Schleife, bis alle Files im Verzeichnis ausgelesen wurden
                while (($file = readdir($dh)) !== false) {
                    //Oft werden auch die Standardordner . und .. ausgelesen, diese sollen ignoriert werden
                    if ($file!="." AND $file !=".." AND $file !=".htaccess") {
                        //Files vom Server entfernen
                        $count++;
                    }
                }
                //geöffnetes Verzeichnis wieder schließen
                closedir($dh);
            }
        }
        return "($count Seiten)";
    }
}
?>