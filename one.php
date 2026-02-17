<?php
    $myfile = fopen("phptestfile.txt", "r");

    while (!feof($myfile)) {
    echo fgets($myfile) ;
}
    fclose($myfile);
?>
