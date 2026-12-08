<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .message {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
        }
        .open {
            color: green;
        }
        .closed {
            color: red;
        }
    </style>
</head>
<body>
    <div class="message">
        <?php
        $status = isset($_GET['status']) ? $_GET['status'] : '';

        if ($status === 'closed') {
            echo "<h1 class='closed'>Payment Channel is Closed</h1>";
            echo "<p>Deposits can only be made between 08:30 AM and 08:30 PM.</p>";
        } elseif ($status === 'open') {
            echo "<h1 class='open'>Payment Channel is Open</h1>";
            echo "<p>You can proceed with your deposit.</p>";
        } else {
            echo "<h1>Invalid Status</h1>";
        }
        ?>
    </div>
</body>
</html>
