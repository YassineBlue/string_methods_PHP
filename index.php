<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <?php 
        $str = "hi brilliant Developers! ";
    ?>
    <h2>String methods</h2>
    <hr>
     <p>$str = "hi brilliant Developers! ";</p>
    <ol>
        <li class="li">Length</li>
            <?= strlen($str) ?><span> - strlen($str)</span>
        <li class="li">Case conversion</li>
            <?= strtoupper($str) ?><span > - strtoupper($str)</span> <br>
            <?= strtolower($str) ?><pan> - strtolower($str)</sapn> <br>
            <?= ucfirst($str) ?><span> - ucfirst($str)</span> <br>
            <?= ucwords($str) ?><span> - ucfirst($str)</span>
        <li class="li">Remove spaces</li>
            <?= trim($str) ?><span> - trim($str)<?= " length -> ".strlen(trim($str))."  (last space removed)";
            $str = rtrim($str); ?> </sapn><br>
            <?= ltrim($str) ?> <span> - ltrim($str)<?= " length -> ".strlen(ltrim($str)) ?></sapn><br>
            <?= rtrim($str)?><span> - rtrim($str) <?= "length -> ".strlen(rtrim($str)) ?></sapn><br>
        <li class="li">Search</li>
            <span>Both of these returns false if the str not found. </span><br>
            <span style="color:red;">Attention ! strpos($str) can return 0 so in comparision we must use === false not == false </span><br>
            <?php echo strpos($str, "bakers") === false ? "Not found" : "found at position ". strpos($str, "bakers") ; ?><span> - strpos($str, "bakers") </sapn><br>
             <?php echo strpos($str, "Developers") === false ? "Not found" : "Found at position ". strpos($str, "Developers") ; ?><span> - strpos($str, "Developers") </sapn><br>
            <?= str_contains($str, "Developers") ?><span> - str_contains($str, "Developers") -> 1 here means "Developers" found in $str</sapn><br>
        <li class="li">Replace</li>
            <?= str_replace("hi", "hello", $str) ?><span> -  str_replace("hi", "hello", $str)</span> <br>
            <span>If the chars to replace arn't found it simply returns the same $str no false or error raised</span>
        <li class="li">Extract</li>
            <?= substr($str, 13) ?> <span> - substr($str, 13)</span><br>
            <?= substr($str, -11) ?><span> - substr($str, -11)</span><br> 
            <?= substr($str, 13,3) ?> <span> - substr($str, 13,3)</span><br>
            <span> substr($str , 27, 4) returns an empty string cause 23 is out of range </span>
        <li class="li">Split & Join</li>
            <span> ->  explode(" ", $str) </span><br>
            <ol>
             <?php foreach(explode(" ", $str) as $item)
             echo "<li>$item</li>";  ?>
            </ol> <br><br>
            
            <span> -> implode("&lt;--&gt;", explode(" ", $str))</span><br>
            <?= implode("<-->", explode(" ", $str)) ?>

        <li class="li">Compare</li>
            <span> strcmp("check" , "check") -> </sapn><?= strcmp("check" , "check") ?><br>
            <span>Returns 0 because both strings are identical</span><br><br>

            <span> strcmp("abc" , "ABC") -> </sapn>
            <?= strcmp("abc" , "ABC") ?><br>
            <span>Returns 1 because 'a' (97) is greater thab 'A' (65). </span><br><br>

            <span> strcmp("abc" , "ABC") -> </span>
            <?= strcmp("ABC" , "abc") ?><br>
            <span>Returns -1 because 'A' (65) is smaller than 'a' (97).</span><br><br>

            
            <span>strcmp() compares two strings character by character.
                It returns 0 if they are identical, a positive value if the first string is greater than the second, and a negative value if it is smaller.</span><br>
    </ol>
</body>
</html>