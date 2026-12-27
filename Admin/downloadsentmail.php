<?php
$dates = date("dMY");
$file_type = "vnd.ms-excel";
$file_name = "Download-Sent-EMailReport-" . $dates . ".xls";
header("Content-Type: application/$file_type");
header("Content-Disposition: attachment; filename=$file_name");
 $servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
    $username = "u836698313_jayaraj";  // Found in your panel
    $password = "Jayaraj@0606"; // You need to check this in your hosting panel
    $database = "u836698313_aahadecorevent"; // Found in your panel

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);
    
     $fromdate=$_GET['fromdate'];
    $todate=$_GET['todate'];
    $phonenumber=$_GET['phonenumber'];
    $email=$_GET['email'];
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
    $cntselectquery = "SELECT COUNT(id) AS total FROM sentmail  where 1 $searchqry";
    $cntresult = $conn->query($cntselectquery);
    $cntrow = $cntresult->fetch_assoc();
    
    $response['totalcount']=$cntrow['total'];
    if($cntrow['total']>=1)
    {
        $selectquery = "SELECT id,name,email,phone,message,event,datentime,eventdate,service FROM sentmail   where 1 $searchqry   order by id desc ";
        $result = $conn->query($selectquery);
        $data = [];
        
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }        
    }
?>

<div class="col-md-12" style="margin-top: 10px;">
    <div id="table-scroll" class="table-noheight">
        <table border="1">
            <thead>
                <tr>
                    <td>S.No</td>
                    <td>Name</td>
                    <td>Phone Number</td>
                    <td>Email</td>
                    <td>Event</td>
                    <td>Service</td>
                    <td>Message</td>
                    <td>Event Date</td>
                    <td>Date and Time</td>
                </tr>
            </thead
            <tbody>
            <?php
            if($cntrow['total']>=1)
            {
                $i=1;
                foreach($data as $eachdata)
                {
                    ?>
                    <tr>
                        <td><?=$i?></td>
                        <td><?=$eachdata['name']?></td>
                        <td><?=$eachdata['phone']?></td>
                        <td><?=$eachdata['email']?></td>
                        <td><?=$eachdata['event']?></td>
                        <td><?=$eachdata['service']?></td>
                        <td><?=$eachdata['message']?></td>
                        <td><?=$eachdata['eventdate']?></td>
                        <td><?=$eachdata['datentime']?></td>
                    </tr>
                    <?php
                    $i++;
                }
            }
            else {
                ?>
                <tr>
                    <td colspan="9"> No Data</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
            </table>
        </div>
        </div>