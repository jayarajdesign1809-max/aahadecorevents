<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

    $servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
    $username = "u836698313_jayaraj";  // Found in your panel
    $password = "Jayaraj@0606"; // You need to check this in your hosting panel
    $database = "u836698313_aahadecorevent"; // Found in your panel

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);
   
    $type=$_POST['type'];
    if($type=='View')
    {
        
        $skip=$_POST['skip'];
        $limit=$_POST['limit'];
        $searchcityname=$_POST['searchcityname'];
        $LocationId=$_POST['LocationId'];
        
        $searchqry='';
        if($searchcityname!='')
        {
             $searchcityname = $conn->real_escape_string($searchcityname); // safe escaping
            $searchqry = " AND pagename LIKE '%$searchcityname%'";
        }
        if($LocationId!='')
        {
            $searchqry.= " AND id='$LocationId'";
        }
        $selectquery = "SELECT COUNT(id) AS total FROM duplicatepage WHERE status=1  $searchqry";
        $result = $conn->query($selectquery);
        $row = $result->fetch_assoc();
        
        $response['totalcount']=$row['total'];
        if($row['total']>=1)
        {
            $selectquery = "SELECT id,pagename,pagetitle FROM duplicatepage WHERE status=1  $searchqry   LIMIT $skip, $limit";
            $result = $conn->query($selectquery);
            $data = [];
            
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
    
            $response['DATA']=$data;            
        }
        
        echo json_encode($response);
    }
    else {
         $landingpageid=$_POST['landingpageid'];
         $selectquery = "SELECT COUNT(id) AS total FROM duplicatepage WHERE status=1 and id='$landingpageid' ";
        $result = $conn->query($selectquery);
        $row = $result->fetch_assoc();
        
        if($row['total']>=1)
        {
             $selectquery = "update  duplicatepage set status=0 where  id='$landingpageid' ";
            $result = $conn->query($selectquery);
            $response['status']=true;            
            $response['message']='Deleted Successfully !';            
        }
        else
        {
             $response['status']=false;         
              $response['message']='Error in deleting record';            
        }
        
        echo json_encode($response);
    }
?>