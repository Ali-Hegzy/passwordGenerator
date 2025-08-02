<?php


$uppercaseLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];

$lowercaseLetters = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z'];

$specialCharacters = ['!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '-', '+', '=', '{', '}', '[', ']', '|', '\\', ':', ';', '"', '\'', '<', '>', ',', '.', '?', '/', '~', '`'];

$numbers = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];

$length = 15;
$container = [];
$text = ""; 

if(isset($_POST["length"])){
    $length = $_POST["length"];

    if(isset($_POST["UpperCase"])){
        array_push($container, $uppercaseLetters);
    }
    if(isset($_POST["LowerCase"])){
        array_push($container, $lowercaseLetters);
    }
    if(isset($_POST["special"])){
        array_push($container, $specialCharacters);
    }
    if(isset($_POST["numbers"])){
        array_push($container, $numbers);
    }

    $max = count($container) - 1;

    for($i = 0;$i < $length;$i++){
        $select = rand(0,$max);
    
        $array = $container[$select];
    
        $text .= $array[rand(0,count($array) - 1)];
    }

    $text = htmlentities($text);

}else{

    array_push($container, $numbers);

    $max = count($container) - 1;

    for($i = 0;$i < $length;$i++){
        $select = rand(0,$max);
    
        $array = $container[$select];
    
        $text .= $array[rand(0,count($array) - 1)];
    }

    $text = htmlentities($text);

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Password Generator</title>
</head>
<body>
    <nav>Password Generator</nav>
    <div class="main">

        <form action="" method="post">
            <div class="result">
                <?php
                    if(isset($text)){
                        echo $text;
                    }
                ?>
            </div>
            <hr>
            <div class="length">
                <input 
                    type="number" 
                    name="length" 
                    placeholder="Length of the password" 
                    value="<?php 
                            if(isset($_POST["length"])){
                                echo $_POST["length"];
                            }else{
                                echo 15;
                            }
                        ?>"
                />
            </div>
            <hr>
            <div class="choice">
                <div class="upper">
                    <input 
                        type="checkbox" 
                        name="UpperCase" 
                        onclick="isEmpty()"
                        <?php 
                            if(isset($_POST["UpperCase"])){
                                echo "checked";
                            }
                        ?>
                    />
                    <label for="UpperCase" >Uppercase</label>
                </div>
                <div class="lower">
                    <input 
                        type="checkbox" 
                        name="LowerCase" 
                        onclick="isEmpty()"
                        <?php 
                            if(isset($_POST["LowerCase"])){
                                echo "checked";
                            }
                        ?>
                    />
                    <label for="LowerCase">Lowercase</label>
                </div>
                <div class="special">
                    <input 
                        type="checkbox" 
                        name="special" 
                        onclick="isEmpty()"
                        <?php 
                            if(isset($_POST["special"])){
                                echo "checked";
                            }
                        ?>
                    />
                    <label for="symbols">Symbols</label>
                </div>
                <div class="nums">
                    <input 
                        type="checkbox" 
                        name="numbers" 
                        onclick="isEmpty()"
                        <?php 
                            if(isset($_POST["numbers"])){
                                echo "checked";
                            }
                        ?>
                    />
                    <label for="Numbers">Numbers</label>
                </div>
            </div>
            <div class="submit">
                <input type="submit" value="Generate" />
            </div>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>