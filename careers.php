<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Application - Zephron Infotech</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<?php   
    require("./mailing/mailfunction.php");

    $name = $_POST["name"];
    $phone = $_POST['phone'];
    $email = $_POST["email"];
    $applyfor = $_POST["status"];
    $experience = $_POST["experience"];
    $otherdetails = $_POST["details"];

    $filename = $_FILES["fileToUpload"]["name"];
	$filetype = $_FILES["fileToUpload"]["type"];
	$filesize = $_FILES["fileToUpload"]["size"];
	$tempfile = $_FILES["fileToUpload"]["tmp_name"];
	$filenameWithDirectory = "".$name.".pdf";  //give path of tmp-uploads folder(available in this project folder) with slash(/ or \ as per your path) at end of path

    $body = "<ul><li>Name: ".$name."</li><li>Phone: ".$phone."</li><li>Email: ".$email."</li><li>Apply For: ".$applyfor."</li><li>Experience: ".$experience." Yrs.</li><li>Resume(Attached Below):</li></ul>";
	if(move_uploaded_file($tempfile, $filenameWithDirectory))
	{
		    $status = mailfunction("support@zephrons.com", "Zephron Infotech Pvt Ltd", $body, $filenameWithDirectory); //reciever
        if($status)
            echo '<div class="career-success-message"><h1>Thank you for your application!</h1><p>We have received your job application and will review it within 2-3 business days.</p><p>For any questions about your application, please email us at: <strong>support@zephrons.com</strong></p></div>';
        else
            echo '<div class="career-success-message"><h1>Thank you for applying!</h1><p>Please send your application directly to: <strong>support@zephrons.com</strong></p><p>Include your resume and mention the position you are applying for.</p></div>';
	}
	else 
	{
		echo '<div class="career-success-message"><h1>File Upload Issue</h1><p>Please send your application directly to: <strong>support@zephrons.com</strong></p><p>Attach your resume and mention the position you are applying for.</p></div>';
	}

?>
</body>
</html>