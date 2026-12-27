<?php

    $servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
    $username = "u836698313_jayaraj";  // Found in your panel
    $password = "Jayaraj@0606"; // You need to check this in your hosting panel
    $database = "u836698313_aahadecorevent"; // Found in your panel

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);


    $blogid=$_POST['blogid'];
    $blogtite=$_POST['blogtite'];
    $content = addslashes($_POST['content']);
    $Category = addslashes($_POST['Category']);
    $pagetitle = addslashes($_POST['pagetitle']);
    $pagedescription = addslashes($_POST['pagedescription']);
    $keyword = addslashes($_POST['keyword']);

    $selectquery = "SELECT COUNT(id) AS total FROM blog WHERE status=1 and id='$blogid' ";
    $result = $conn->query($selectquery);
    $row = $result->fetch_assoc();
    if($row['total']!=0)
    {
        $updatequery = "update blog set blogtite='$blogtite',blogcontent='$content',Category='$Category',pagetitle='$pagetitle',pagedescription='$pagedescription',keyword='$keyword' where id='$blogid' limit 1";
        $stmt = $conn->prepare($updatequery);
        $stmt->execute();
        $stmt->close();

        $status['status']=true;
        $status['msg']='Blog has been Updated Successfully';
    }
    else
    {
        $status['status']=false;
        $status['msg']='failed to Update Blog page';
    }
    
   

    echo json_encode($status);

?>