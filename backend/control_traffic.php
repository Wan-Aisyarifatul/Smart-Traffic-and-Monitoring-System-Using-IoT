<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $junction = $_POST['junction'];
    $light = $_POST['light'];
    
    // Replace with the IP address of your Raspberry Pi Pico W
    $pico_ip = '192.168.43.224';
    $url = "http://$pico_ip/control?junction=$junction&light=$light";
    file_get_contents($url);
    

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traffic Light Control</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e6e6fa; /* Pale purple background */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        .junction {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 20px;
            text-align: center;
        }

        .light-button {
            display: inline-block;
            width: 80px;
            height: 120px;
            margin: 10px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            position: relative;
        }

        .light-button.red {
            background-color: #ff4d4d; /* Red */
        }

        .light-button.yellow {
            background-color: #ffff4d; /* Yellow */
        }

        .light-button.green {
            background-color: #4dff4d; /* Green */
        }

        .light-button.off {
            background-color: #ccc; /* Grey for Off */
        }

        .light-button:focus {
            outline: none;
        }

        .light-button:hover {
            transform: scale(1.05);
            transition: transform 0.2s;
        }

        .light-button span {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            font-weight: bold;
            color: #fff;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <h1>Control Traffic Lights</h1>

    <div class="junction">
        <h2>Junction 1</h2>
        <form method="POST">
            <input type="hidden" name="junction" value="j1">
            <button class="light-button red" name="light" value="red"><span>Red</span></button>
            <button class="light-button yellow" name="light" value="yellow"><span>Yellow</span></button>
            <button class="light-button green" name="light" value="green"><span>Green</span></button>
            <button class="light-button off" name="light" value="off"><span>Off</span></button>
        </form>
    </div>

    <div class="junction">
        <h2>Junction 2</h2>
        <form method="POST">
            <input type="hidden" name="junction" value="j2">
            <button class="light-button red" name="light" value="red"><span>Red</span></button>
            <button class="light-button yellow" name="light" value="yellow"><span>Yellow</span></button>
            <button class="light-button green" name="light" value="green"><span>Green</span></button>
            <button class="light-button off" name="light" value="off"><span>Off</span></button>
        </form>
    </div>
</body>
</html>
