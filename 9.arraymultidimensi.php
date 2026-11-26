<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
        #cara pertama mendeklarasikan array multidimensi
        print ("CARA PERTAMA MENDEKLARASIKAN ARRAY MULTIDIMENSI: <br/>");
        $buah = array(
            "apel"=> array ("warna"=>"merah", "rasa"=>"manis"),
            "pisang"=>array ("warna"=>"kuning", "rasa"=>"manis"));

        print "Warna buah apel adalah : ";
        print $buah["apel"]["warna"]."<br/>";
        print "Warna buah pisang adalah : ";
        print $buah["pisang"]["warna"];

        echo "<br/><br/><br/>";

        #cara kedua mendeklarasikan array multidimensi
        print ("CARA KEDUA MENDEKLARASIKAN ARRAY MULTIDIMENSI: <br/>");
        $buah = array(
            array("apel","merah","manis"),
            array("pisang","kuning","manis")
        );

        echo $buah[0][0]."- WARNA: ". $buah[0][1]."- RASA: ".$buah[0][2]."<br/>";
        echo $buah[1][0]."- WARNA: ". $buah[1][1]."- RASA: ".$buah[1][2]."<br/>";
    ?>
</body>
</html>