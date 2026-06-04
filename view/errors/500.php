<?php

declare(strict_types=1);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>500 Server Error</title>

    <style>

        body {

            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .error-box {

            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 {

            color: #dc3545;
            margin-bottom: 10px;
        }

        p {

            color: #666;
        }

        a {

            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: white;
            background: #007bff;
            padding: 10px 20px;
            border-radius: 5px;
        }

    </style>

</head>

<body>

<div class="error-box">

    <h1>500</h1>

    <p>Internal Server Error</p>

    <a href="index.php">

        Back Home

    </a>

</div>

</body>

</html>