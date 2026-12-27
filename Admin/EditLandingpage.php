<?php
if(in_array('id',$_GET))
{
    echo "URL Parameter is missing";
    die();
}
$LocationID=$_GET['id'];
$servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
$username = "u836698313_jayaraj";  // Found in your panel
$password = "Jayaraj@0606"; // You need to check this in your hosting panel
$database = "u836698313_aahadecorevent"; // Found in your panel

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

$selectquery = "SELECT COUNT(id) AS total FROM duplicatepage WHERE status=1 and id='$LocationID' ";
$result = $conn->query($selectquery);
$row = $result->fetch_assoc();

if($row['total']>=1)
{
    $selectquery = "SELECT id,pagename,pagetitle,pagedescription,blogtitle,blogcontent,keyword,alt_name FROM duplicatepage WHERE status=1 and id='$LocationID' ";
    $result = $conn->query($selectquery);
    $row = $result->fetch_assoc();
    $response['DATA']=$row;            
}
else
{
    echo "No data found";
    die();
}

?>
<?php include('kabaliheader.php') ?>
<body>
<div class="container-scroller">
<?php include('kabalisidebar.php') ?>
<style>
      #blogcontent {
        width: 490px; /* Fixed width */
        min-height: 100px; /* Minimum height */
        max-height: 200px; /* Maximum height */
        resize: vertical; /* Only allow vertical resizing */
    }
      #pagedescription {
        width: 490px; /* Fixed width */
        min-height: 100px; /* Minimum height */
        max-height: 200px; /* Maximum height */
        resize: vertical; /* Only allow vertical resizing */
    }
      #keyword {
        width: 490px; /* Fixed width */
        min-height: 100px; /* Minimum height */
        max-height: 200px; /* Maximum height */
        resize: vertical; /* Only allow vertical resizing */
    }
</style>
<div class="container-fluid page-body-wrapper">
<?php include('kabalisidebar2.php') ?>

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <form class="main-form" id="editblogform">
                    <div class="row">
                        <div class="col-md-12 headerlabel" align="center">Edit Landing Page</div>
                    </div>       
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-5">
                            <label >City</label>                    
                            <input type="hidden" class="form-control"  name="pageid" id="pageid" value="<?=$row['id']?>">
                            <input type="text" class="form-control"  name="pagename" id="pagename" style="width:489px;" style="form-control" value="<?=$row['pagename']?>" readonly>
                        </div>
                        <div class="col-md-3"></div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-5">
                            <label >Blog Title</label>                    
                            <input type="text" class="form-control"  name="blogtitle" id="blogtitle" style="width:489px;" style="form-control"   value="<?=$row['blogtitle']?>">
                        </div><br>
                        <div class="col-md-3"></div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Blog Content</label>                    
                            <textarea class="form-control"  name="blogcontent" id="blogcontent" style="form-control" ><?=$row['blogcontent']?></textarea>
                        </div>       
                        <div class="col-md-3"></div>
                    </div><br>
                      <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-5">
                            <label >Page Title</label>                    
                            <input type="text" class="form-control"  name="pagetitle" id="pagetitle" style="width:489px;" style="form-control"  value="<?=$row['pagetitle']?>">
                        </div> 
                        <div class="col-md-3"></div>
                    </div><br>
                    <div class="row">  
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Page description</label>                    
                            <textarea class="form-control"  name="pagedescription" id="pagedescription" style="form-control" ><?=$row['pagedescription']?></textarea>
                        </div>
                        <div class="col-md-3"></div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Page Keywords</label>                    
                            <textarea class="form-control"  name="keyword" id="keyword" style="form-control" ><?=$row['keyword']?></textarea>
                        </div>
                        <div class="col-md-3"></div>
                    </div><br>
                    
                    <div class="row">
                        <div class="col-md-12" align="center">
                        <button type="button" class="btn btn-primary" onclick="EditLocation()">Submit</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- content-wrapper ends -->
    </div>
        
</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.getElementById("pagename").addEventListener("input", function () {
        this.value = this.value.replace(/\s+/g, '');
    });
    EditLocation=()=>
    {
        var formData = new FormData(document.getElementById('editblogform'));
        $.ajax({
            url: 'duplicate_edit_ajax.php', 
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
               console.log(response);
               var result=JSON.parse(response);
                console.log(result.status);
                if(result.status==true)
                {
                    alert(result.msg);
                    document.getElementById("editblogform").reset();
                    window.location.href = "viewlandingpage.php";
                }
                else
                {
                    alert(result.msg);
                    document.getElementById("editblogform").reset();
                }
               
            },
            error: function(error) {
               alert('Something went wrong!');
               console.log(error);
            }
        });
    }
</script>
<?php include('kabalifooter.php') ?>
