<?php
// Define your Raspberry Pi Pico W IP address
$picoIp = '192.168.43.224'; // Replace with your Pico's actual IP address

// Function to send the HTTP request to Raspberry Pi Pico W
function sendCommandToPico($color) {
    global $picoIp;
    $url = "http://$picoIp/control?color=$color";

    // Initialize a cURL session
    $ch = curl_init($url);

    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute the cURL session and get the response
    $response = curl_exec($ch);

    // Check if there was an error during the request
    if ($response === false) {
        return "Error: Unable to connect to Raspberry Pi Pico W. " . curl_error($ch);
    } else {
        return "Traffic light set to $color.";
    }

    // Close the cURL session
    curl_close($ch);
}

// Check if the 'color' parameter is set and process the request
$message = '';
if (isset($_GET['color'])) {
    $color = $_GET['color'];
    if (in_array($color, ['red', 'yellow', 'green'])) {
        $message = sendCommandToPico($color);
    } else {
        $message = "Invalid color parameter.";
    }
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
      text-align: center;
      margin-top: 50px;
    }
    a {
      display: inline-block;
      padding: 10px 20px;
      font-size: 18px;
      margin: 10px;
      text-decoration: none;
      color: #fff;
    }
    .red { background-color: #f44336; }
    .yellow { background-color: #ffeb3b; color: #000; }
    .green { background-color: #4caf50; }
    .message { margin-top: 20px; font-size: 20px; color: #333; }
  </style>
</head>
<body>
  <h1>Control Traffic Lights</h1>
  <a href="?color=red" class="red">Set Red Light</a>
  <a href="?color=yellow" class="yellow">Set Yellow Light</a>
  <a href="?color=green" class="green">Set Green Light</a>

  <?php if ($message): ?>
    <div class="message"><?php echo $message; ?></div>
  <?php endif; ?>
</body>
</html>
