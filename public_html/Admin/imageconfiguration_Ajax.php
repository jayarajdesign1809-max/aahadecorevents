<?php

$servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
$username = "u836698313_jayaraj";  // Found in your panel
$password = "Jayaraj@0606"; // You need to check this in your hosting panel
$database = "u836698313_aahadecorevent"; // Found in your panel

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

$type=$_POST['type'];
if($type=="Slidderimage")
{
    
    $selectquery = "SELECT COUNT(id) AS total FROM slidderimage  ";
    $result = $conn->query($selectquery);
    $row = $result->fetch_assoc();
    
    if($row['total']>=1)
    {
        //update
        $uploadedImages = $_FILES['image'];
        $imageColumns = ['image1', 'image2', 'image3', 'image4', 'image5'];
        $uploadDir = "uploads/";
        $updateParts = [];
        $params = [];
        $types = "";
        
        $getquery = "SELECT * FROM slidderimage limit 1 ";
        $getresult = $conn->query($getquery);
        $getrow = $getresult->fetch_assoc();
        
        $recordId=$getrow['id'];
        
        $currentimagenumber=0;
        for ($i = 0; $i < count($uploadedImages['name']); $i++) {
            $currentimagenumber=$i+1;
             $imagename="image".$currentimagenumber;
            if (!empty($uploadedImages['name'][$i])) {
                $tmpName = $uploadedImages['tmp_name'][$i];
                $originalName = basename($uploadedImages['name'][$i]);
                $targetPath = $uploadDir . $originalName;
                if($getrow[$imagename]!='')
                {
                     if (unlink($getrow[$imagename])) {
                     }
                }
                
                if (move_uploaded_file($tmpName, $targetPath)) {
                    $updateSql = "UPDATE slidderimage SET $imagename='$targetPath' WHERE id =$recordId ";
                     $stmt = $conn->prepare($updateSql);
                     $stmt->execute();
                }
            }
        }
          echo "Images updated successfully.";
    }
    else {
        //insert
        $uploadedImages = $_FILES['image'];
        $imagePaths = ["", "", "", "", ""]; // initialize placeholders for 5 images
    
        $uploadDir = "uploads/"; // create this folder if not exists
        for ($i = 0; $i < count($uploadedImages['name']); $i++) {
            if (!empty($uploadedImages['name'][$i])) {
                $tmpName = $uploadedImages['tmp_name'][$i];
                $originalName = basename($uploadedImages['name'][$i]);
                $targetPath = $uploadDir  . $originalName;
    
                if (move_uploaded_file($tmpName, $targetPath)) {
                    $imagePaths[$i] = $targetPath;
                }
            }
        }
        
        
        $stmt = $conn->prepare("INSERT INTO slidderimage (image1, image2, image3, image4, image5) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", ...$imagePaths); // spread the array into 5 parameters
        $stmt->execute();
    
        echo "Images uploaded and saved to database!";
        
    }
}
elseif($type=="storyimage")
{
    $selectquery = "SELECT COUNT(id) AS total FROM storyimage  ";
    $result = $conn->query($selectquery);
    $row = $result->fetch_assoc();
    
    if($row['total']>=1)
    {
        //update
         $uploadedImages = $_FILES['image'];
        $imageColumns = ['image1', 'image2', 'image3', 'image4', 'image5','image6','image7','image8'];
        $uploadDir = "uploads/";
        $updateParts = [];
        $params = [];
        $types = "";
        
        $storyqry = "SELECT * FROM storyimage  limit 1";
        $storyqry = $conn->query($storyqry);
        $getrow = $storyqry->fetch_assoc();
        $recordId=$getrow['id'];
        
        $currentimagenumber=0;
        for ($i = 0; $i < count($uploadedImages['name']); $i++) {
            $currentimagenumber=$i+1;
            $imagename="image".$currentimagenumber;
            if (!empty($uploadedImages['name'][$i])) {
                $tmpName = $uploadedImages['tmp_name'][$i];
                $originalName = basename($uploadedImages['name'][$i]);
                $targetPath = $uploadDir . $originalName;
                if($getrow[$imagename]!='')
                {
                     if (unlink($getrow[$imagename])) {
                     }
                }
                if (move_uploaded_file($tmpName, $targetPath)) {
                     $updateSql = "UPDATE storyimage SET $imagename='$targetPath' WHERE id =$recordId ";
                     $stmt = $conn->prepare($updateSql);
                     $stmt->execute();
                }
            }
        }
         
        
        
       
        echo "Images updated successfully.";
    }
    else {
        //insert
        $uploadedImages = $_FILES['image'];
        $imagePaths = ["", "", "", "", "","","",""]; // initialize placeholders for 5 images
    
        $uploadDir = "uploads/"; // create this folder if not exists
        for ($i = 0; $i < count($uploadedImages['name']); $i++) {
            if (!empty($uploadedImages['name'][$i])) {
                $tmpName = $uploadedImages['tmp_name'][$i];
                $originalName = basename($uploadedImages['name'][$i]);
                $targetPath = $uploadDir . $originalName;
    
                if (move_uploaded_file($tmpName, $targetPath)) {
                    $imagePaths[$i] = $targetPath;
                }
            }
        }
        
        
        $stmt = $conn->prepare("INSERT INTO storyimage (image1, image2, image3, image4, image5, image6, image7, image8) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", ...$imagePaths); // spread the array into 5 parameters
        $stmt->execute();
    
        echo "Images uploaded and saved to database!";
        
    }
}
elseif($type=="storyimage")
{
    $ImageType=$_POST['ImageType'];
    $imagenumber=$_POST['imagenumber'];
    if($ImageType=='Slidder')
    {
        if($imagenumber!='')
        {
            $selectquery = "SELECT COUNT(id) AS total FROM slidderimage where im ";
            $result = $conn->query($selectquery);
            $row = $result->fetch_assoc();
            
            if($row['total']>=1)
            {
                
            }
        }
    }
}
?>