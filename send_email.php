<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data from the form
    $name = htmlspecialchars($_POST['full_name']);
    $email = htmlspecialchars($_POST['user_email']);
    $message = htmlspecialchars($_POST['user_message']);
    
    // Instead of actually sending an email (which fails on localhost),
    // we display a "Success Receipt" to prove the PHP is working.
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Message Sent - SheWalk</title>
        <style>
            body { background: #000; color: #fff; font-family: 'Arial', sans-serif; text-align: center; padding: 50px; }
            .receipt { border: 2px solid #D4AF37; display: inline-block; padding: 30px; border-radius: 15px; }
            h1 { color: #D4AF37; }
            p { font-size: 1.2rem; }
            .data { color: #aaa; font-style: italic; }
            a { color: #D4AF37; text-decoration: none; border: 1px solid #D4AF37; padding: 10px 20px; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class="receipt">
            <h1>✔ Message Received!</h1>
            <p>Thank you, <strong><?php echo $name; ?></strong>.</p>
            <p>The PHP "Manager" has captured your data successfully.</p>
            <hr style="border-color: #333;">
            <p class="data">Captured Email: <?php echo $email; ?></p>
            <p class="data">Your Message: "<?php echo $message; ?>"</p>
            <br>
            <a href="index.php">Return to Home</a>
        </div>
    </body>
    </html>
    <?php
} else {
    // If someone tries to access this page directly, send them back to the form
    header("Location: contact.php");
}
?>