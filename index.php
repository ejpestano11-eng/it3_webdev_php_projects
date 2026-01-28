<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Junior Dev Onboarding</title>
    <style>
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f2f5;
            font-family: Arial,sans-serif;
        }
        .card{
            background: red;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px;
            width: 350px;
            text-align: center;
        }
        .system-info{
        margin-top: 20px; 
        padding-top: 10px;
        border-top: 1px solid #000000; 
        font-size: 0.9em;}

    </style>
</head>
<body>
    <div class="card">
        <h1>KURT TORCELINO </h1>
        <p> Junior Software Engineer</p>
        <h3>Technical Skills</h3>

        <ul style="list-style:none; padding: 0;">
            <li>HTML/CSS/JS </li>
        </ul>

        <button id="initBtn">Initialize System</button>
        <div class="system.info">
            <h3>Server Status: Online</h3> <p> <strong> Date & Time: </strong> <?php echo phpversion(); ?></p>
        </div>
    </div>
    <script>
        document.getElementById("initBtn").addEventListener('click', function() {
            alert('Welcome to the Team!');
        });
    </script>

</body>
</html>