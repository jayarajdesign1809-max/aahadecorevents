<?php
$servername = "localhost";
$username = "u836698313_jayaraj";
$password = "Jayaraj@0606";
$database = "u836698313_aahadecorevent";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// reCAPTCHA secret key
$recaptcha_secret = "6Lcrg4srAAAAAIR99H3spT1EW5jSsL2DBSXWRTFK";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verify reCAPTCHA
    if (!isset($_POST['recaptcha_token'])) {
        die("reCAPTCHA verification failed.");
    }

    $recaptcha_token = $_POST['recaptcha_token'];
    $verify_url = "https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_token}";
    $response = file_get_contents($verify_url);
    $response_keys = json_decode($response, true);

    if (!$response_keys["success"] || $response_keys["score"] < 0.5) {
        die("reCAPTCHA verification failed. Please try again.");
    }

    // Sanitize input
    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $name = test_input($_POST['name']);
$email = isset($_POST['email']) ? test_input($_POST['email']) : '';
    $phone = test_input($_POST['phone']);
    $event = test_input($_POST['event']);
    $budget = isset($_POST['budget']) ? test_input($_POST['budget']) : '';
    $pagemessage = test_input($_POST['message']);
    $page = $_POST['page'] ?? '';
    $page = test_input($page);


    
if (!empty($_POST['date'])) {
    $timestamp = strtotime($_POST['date']);
    $date = $timestamp ? date('d/m/Y', $timestamp) : $_POST['date'];
} else {
    $date = '';
}

    
    
    $location = isset($_POST['location']) ? $_POST['location'] : '';
    $client_ip = $_SERVER['REMOTE_ADDR'];

    $message = " <table  width='60%' style='border:1px solid black;'>
      <th style='background-color:#0051A4;color:#FFFFFF;text-align: center;'>Description</th>
      <th style='background-color:#0051A4;color:#FFFFFF;text-align: center;'>Value</th>
      <tr style='background-color:#AAD4FF;'><td width='65%'>Name</td><td>{$name}</td></tr>
      <tr style='background-color:#AAD4FF;'><td width='65%'>Phone</td><td>{$phone}</td></tr>
      
   <tr style='background-color:#AAD4FF;'><td width='65%'>Event</td><td>{$event}</td></tr>
<tr style='background-color:#AAD4FF;'><td width='65%'>Budget Range</td><td>{$budget}</td></tr>";

    if ($date != '') {
        $message .= "<tr style='background-color:#AAD4FF;'><td width='65%'>Date</td><td>{$date}</td></tr>";
    }
    if ($location != '') {
        $message .= "<tr style='background-color:#AAD4FF;'><td width='65%'>Service</td><td>{$location}</td></tr>";
    }
    
    if ($email != '') {
    $message .= "<tr style='background-color:#AAD4FF;'><td width='65%'>Email</td><td>{$email}</td></tr>";
   }

    $message .= "<tr style='background-color:#AAD4FF;'><td width='65%'>Message</td><td>{$pagemessage}</td></tr></table>";

    // Send email
    $to = "aahadecorevents@gmail.com,info@aahadecorevents.com";
    $subject = 'Enquiry From aahadecorevents.com';
    if (!empty($page)) {
        $subject .= ' :- ' . $page;
    }
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From:no-reply@aahadecorevents.com";

    $datentime = date('Y-m-d H:i:s');
    $insertquery = "INSERT INTO sentmail (`name`,`phone`,`email`,`message`,`event`,`datentime`,`service`,`eventdate`) VALUES (?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($insertquery);
    $stmt->bind_param("ssssssss", $name, $phone, $email, $pagemessage, $event, $datentime, $location, $date);
    $stmt->execute();
    $stmt->close();

    if (mail($to, $subject, $message, $headers)) {
        echo "<meta http-equiv='refresh' content='3; url=index.php' /><br/><center><h3>Thank you..! </h3>.<h4> Your mail has been sent. We will contact soon.</h4></center>";
    } else {
        echo "<meta http-equiv='refresh' content='3; url=contact.php' /><br/><center><h3>Sorry ..! </h3>.<h4> Your mail not sent. Please Try Again.</h4></center>
        <a href='javascript: history.go(-1)'>Click here to go back</a>";
    }
}
?>
