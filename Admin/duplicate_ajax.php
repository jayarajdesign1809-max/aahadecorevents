<?php

    $servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
    $username = "u836698313_jayaraj";  // Found in your panel
    $password = "Jayaraj@0606"; // You need to check this in your hosting panel
    $database = "u836698313_aahadecorevent"; // Found in your panel

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);


    $pagename=$_POST['pagename'];
    $pagetitle = addslashes($_POST['pagetitle']);
    $pagedescription = addslashes($_POST['pagedescription']);
    $blogtitle = addslashes($_POST['blogtitle']);
    $blogcontent = addslashes($_POST['blogcontent']);
    $keyword = addslashes($_POST['keyword']);

    $selectquery = "SELECT COUNT(id) AS total FROM duplicatepage WHERE status=1 and pagename='$pagename' ";
    $result = $conn->query($selectquery);
    $row = $result->fetch_assoc();
    
    if($row['total']==0)
    {
        $insertquery = "INSERT INTO duplicatepage (`pagename`,`pagetitle`,`pagedescription`,`blogtitle`,`blogcontent`,`keyword`) VALUES ('$pagename','$pagetitle','$pagedescription','$blogtitle','$blogcontent','$keyword')";
        $stmt = $conn->prepare($insertquery);
        $stmt->execute();
        $stmt->close();
    
        
        $status['status']=true;
        $status['msg']='Page has been created Successfully';
    }
    else
    {
        $status['status']=false;
        $status['msg']='failed to create page';
    }
    
   

    echo json_encode($status);

?>