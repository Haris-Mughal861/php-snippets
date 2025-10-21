<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Data</title>
</head>
<body>

<style>
    body{
        background-color: lightgreen;
    }

    .container{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        gap: 35px;
        margin: 10px;
        


    }
    .name{
        gap: 20px;
        width: 270px;
        height: 40px;
        
    }
    .number{
        gap: 10px;
        width: 400px;
        height: 40px;
    }

</style>

<?php

require ('config2.php');

?>

<h2>Enter Data</h2>

<form action="show.php" method="POST" class="container">

<div>
    <label>Name:</label>
    <input type="text" name="name" require class="name">
</div>
<div>
    <label>Email:</label>
    <input type="email" name="email" require class="name">
</div>
<div>
    <label>Number:</label>
    <input type="number" name="number" require class="number">
</div>

<button type="submit">submit</button>



</form>
    
</body>
</html>