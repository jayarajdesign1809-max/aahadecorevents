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
        $fromdate=$_POST['fromdate'];
        $todate=$_POST['todate'];
        $phonenumber=$_POST['phonenumber'];
        $email=$_POST['email'];
        $searchqry='';
        if($email!='')
        {
            $searchqry .= " AND email='$email'";
        }
        
        if($phonenumber!='')
        {
            $searchqry .= " AND phone='$phonenumber'";
        }
        if($fromdate!='' && $todate!='')
        {
            $fromdate=date('Y-m-d',strtotime($fromdate));
            $todate=date('Y-m-d',strtotime($todate));
            $searchqry .= " and currenttime BETWEEN '$fromdate 00:00:00' AND '$todate 23:59:59' ";
        }
        $selectquery = "SELECT COUNT(id) AS total FROM sentmail  where 1 $searchqry";
        $result = $conn->query($selectquery);
        $row = $result->fetch_assoc();
        
        $response['totalcount']=$row['total'];
        if($row['total']>=1)
        {
            $selectquery = "SELECT id,name,email,phone,message,event,datentime,eventdate,service FROM sentmail   where 1 $searchqry   order by id desc LIMIT $skip, $limit ";
            $result = $conn->query($selectquery);
            $data = [];
            
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
    
            $response['DATA']=$data;            
        }
        
        echo json_encode($response);
    }
?>