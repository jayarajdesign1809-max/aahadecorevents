<?php


$servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
$username = "u836698313_jayaraj";  // Found in your panel
$password = "Jayaraj@0606"; // You need to check this in your hosting panel
$database = "u836698313_aahadecorevent"; // Found in your panel

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

$sql = "SELECT COUNT(*) AS total FROM blog";
$result = $conn->query($sql);

$pagename=$_POST['pagename'];
$pagetitle=$_POST['pagetitle'];
$pagedescription=$_POST['pagedescription'];
$keyword=$_POST['keyword'];
$blogtitle=$_POST['blogtitle'];
$content = addslashes($_POST['content']);
$Category = addslashes($_POST['Category']);
if(!empty($_FILES))
{
    $targetDir = "../blog/"; // Folder to store images
    $imageName = basename($_FILES["BlogImage"]["name"]);
    $targetFilePath = $targetDir . $imageName;
    $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // Allowed file types
    $allowedTypes = array("jpg", "jpeg", "png", "gif");

    if (in_array($imageFileType, $allowedTypes)) {
        // Move file to uploads folder
        if (move_uploaded_file($_FILES["BlogImage"]["tmp_name"], $targetFilePath)) {
           $insertquery = "INSERT INTO blog (`pagename`,`pagetitle`,`pagedescription`,`blogtite`,`blogcontent`,`imagepath`,`category`,`keyword`) VALUES ('$pagename','$pagetitle','$pagedescription','$blogtitle','$content','$imageName','$Category','$keyword')";
            $stmt = $conn->prepare($insertquery);
            $stmt->execute();
            $stmt->close();
            $status['status']=true;
            $status['msg']='Updated Successfully';
            
        } else {
            $status['status']=false;
            $status['msg']='Error uploading file';
        }
    } else {
        $status['status']=false;
        $status['msg']='Only JPG, JPEG, PNG, and GIF files are allowed';
    }
}



echo json_encode($status);


?>
