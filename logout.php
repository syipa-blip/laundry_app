<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #e0e0e0, #c0c0c0);
            font-family: 'Poppins', sans-serif;
        }
        .logout-box{
            text-align: center;
            background-color: rgba(255,255,255,0.9);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h1{
            font-size: 2.5rem;
            margin-bottom: 20px;
            animation: fadeIn 1s ease forwards;
        }
        p{
            font-size: 1.2rem;
            color: #555;
            animation: fadeIn 2s ease forwards;
        }
        @keyframes fadeIn{
            0%{opacity:0; transform: translateY(-20px);}
            100%{opacity:1; transform: translateY(0);}
        }
    </style>
    <meta http-equiv="refresh" content="3;url=login.php">
</head>
<body>
    <div class="logout-box">
        <h1>👋 Sampai Jumpa!</h1>
        <p>Anda akan diarahkan ke halaman login...</p>
    </div>
</body>
</html>