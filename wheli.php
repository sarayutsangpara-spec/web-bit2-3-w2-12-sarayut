<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body{
        background: linear-gradient(135deg,#667eea,#764ba2);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 30px;
    }

    h1{
        color: white !important;
        background: rgba(255,255,255,0.15);
        padding: 15px 25px;
        border-radius: 15px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,.2);
    }

    a{
        text-decoration: none;
        color: white;
        background: #ff6b6b;
        padding: 10px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        transition: .3s;
    }

    a:hover{
        background: #ee5253;
        transform: translateY(-2px);
    }

    form{
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,.15);
        width: 350px;
        text-align: center;
        margin-bottom: 25px;
    }

    label{
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    input[type="number"]{
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        margin-bottom: 15px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
    }

    input[type="submit"]{
        background: #667eea;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        transition: .3s;
    }

    input[type="submit"]:hover{
        background: #4c63d2;
    }

    h2{
        color: white;
        margin-bottom: 15px;
        text-shadow: 1px 1px 3px rgba(0,0,0,.3);
    }

    span{
        display: block;
        background: white;
        width: 250px;
        text-align: center;
        padding: 10px;
        margin: 5px auto;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0,0,0,.1);
        color: #333 !important;
        font-size: 16px !important;
        font-weight: bold;
    }
</style>

</head>

<body>
    <?php 
     echo  "<H1 style='color:red' >w1sarayut sangpara 12 bit2/3 12</H1>";
    ?>
    <a href="index.php" >index</a>
    <form action="">
        <label for="num">เลขแม่สูตรคูณเพลินเพลงบรรเลงแล้วท่อง</label>
        <input type="number" name="num" id="num" required>
        <input type="submit" value="คำนวณสูตรคูณเพลินเพลงบรรเลงแล้วท่อง">

</form>  

<?php
        if (isset($_GET["num"])) {
            $num = $_GET["num"];
            echo "<h2>สูตรคูณแม่ " . $num . "</h2>";

            $i = 1;                          
            while ($i <= 12) {               
                echo "<span style='color:#888;font-size:14px;line-height:1.9'>"
                     . $num . "x" . $i . "=" . $num * $i
                     . "</span><br>";
                $i++;                      
}
        }
    ?>

</body>
</html>