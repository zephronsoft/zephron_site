<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Zephron Infotech</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<?php   
    require("./mailing/mailfunction.php");

    $name = $_POST["name"];
    $phone = $_POST['phone'];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $body = "<ul><li>Name: ".$name."</li><li>Phone: ".$phone."</li><li>Email: ".$email."</li><li>Message: ".$message."</li></ul>";

    $status = mailfunction("support@zephrons.com", "Zephron Infotech Pvt Ltd", $body); //reciever
    if($status)
        echo '<div class="contact-success-message"><h1>Thank you for contacting us!</h1><p>We have received your message and will get back to you within 24 hours.</p><p>For urgent matters, please email us directly at: <strong>support@zephrons.com</strong></p></div>';
    else
        echo '<div class="contact-success-message"><h1>Thank you for your message!</h1><p>Please send your inquiry directly to: <strong>support@zephrons.com</strong></p><p>We will respond to you within 24 hours.</p></div>';    
?>
</body>
</html>