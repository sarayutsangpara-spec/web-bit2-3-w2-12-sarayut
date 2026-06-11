<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    flex-direction:column;
    align-items:center;
    padding:40px 20px;
    background:linear-gradient(
        135deg,
        #0f172a,
        #1e293b,
        #3b82f6
    );
}

h1{
    color:#fff !important;
    margin-bottom:20px;
    padding:15px 30px;
    border-radius:20px;
    background:rgba(255,255,255,.1);
    backdrop-filter:blur(10px);
    box-shadow:0 8px 30px rgba(0,0,0,.3);
}

a{
    text-decoration:none;
    color:#fff;
    background:#22c55e;
    padding:12px 25px;
    border-radius:12px;
    margin-bottom:25px;
    transition:.3s;
    font-weight:bold;
}

a:hover{
    transform:scale(1.05);
    background:#16a34a;
}

form{
    width:380px;
    background:rgba(255,255,255,.1);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,.2);
    padding:30px;
    border-radius:25px;
    box-shadow:0 8px 32px rgba(0,0,0,.25);
    text-align:center;
}

label{
    color:white;
    font-size:20px;
    font-weight:bold;
}

input[type="number"]{
    width:100%;
    padding:12px;
    margin:15px 0;
    border:none;
    outline:none;
    border-radius:12px;
    background:rgba(255,255,255,.9);
    font-size:16px;
}

input[type="submit"]{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:linear-gradient(90deg,#06b6d4,#3b82f6);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

input[type="submit"]:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 20px rgba(59,130,246,.5);
}

h2{
    color:white;
    margin-top:30px;
    margin-bottom:15px;
}

span{
    display:block;
    width:320px;
    margin:8px auto;
    padding:12px;
    border-radius:12px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(8px);
    color:white !important;
    font-size:16px !important;
    font-weight:bold;
    text-align:center;
    border:1px solid rgba(255,255,255,.2);
    transition:.3s; 
}

span:hover{
    transform:translateX(8px);
    background:rgba(255,255,255,.25);
}
</style>
</head>


<body>


    <?php 
     echo  "<H1 style='color:red' >w1sarayut sangpara 12 bit2/3 12</H1>";
    ?>
    <a href="wheli.php" >wheli</a>
     <form action="">
        <label for="">เลขแม่สูตรคูณ</label> <br>
        <input  type="number" name="num" id=""> 
        <input type="submit" value="คำนวณ">

     </form>

     <?php
        if (isset($_GET["num"])) {
            $num = $_GET["num"];
            echo "<h2>สูตรคูณแม่ " . $num . "</h2>";
            for ($i = 1; $i <= 12; $i++) {
                echo "<span style='color:#888;font-size:14px;line-height:1.9'>" . $num . "x" . $i . "=" . $num * $i . "</span><br>";
            }
        }
    ?>
</body>
</html>