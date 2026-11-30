<?php
    $folderPath = $_SERVER["SCRIPT_NAME"];
    $dirPath = dirname($_SERVER["SCRIPT_NAME"]);
    $urlPath = $_SERVER["REQUEST_URI"];
    $url = substr($urlPath, strlen($dirPath));

    define("URL", $url);

   /* echo "<pre>";
    var_dump($_SERVER);
    echo "</pre>";

    echo "<br><br><br><br>";
    echo "dir name: ", $dirPath;
    echo "<br>";
    echo "Script name: ", $folderPath;
    echo "<br>";
    echo "urlPath: ", $urlPath;
    echo "<br>";
    echo "url:", $url;
    echo "<br>";*/
