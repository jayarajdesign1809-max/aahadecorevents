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

$selectquery = "SELECT COUNT(id) AS total FROM blog WHERE status=1 and id='$LocationID' ";
$result = $conn->query($selectquery);
$row = $result->fetch_assoc();

if($row['total']>=1)
{
    $selectquery = "SELECT id,blogtite,blogcontent,Category,pagename,pagetitle,pagedescription,keyword FROM blog WHERE status=1  and id='$LocationID'";
    $result = $conn->query($selectquery);
    $row = $result->fetch_assoc();
    $response['DATA']=$row;     
    $selectcategory1='';
    $selectcategory2='';
    if($row['Category']==1)
    {
        $selectcategory1='selected';
    }
    else if($row['Category']==2)
    {
        $selectcategory2='selected';
    }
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
        width: 350px; /* Fixed width */
        min-height: 100px; /* Minimum height */
        max-height: 200px; /* Maximum height */
        resize: vertical; /* Only allow vertical resizing */
    }
</style>
<!--<script src="https://cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>-->
    <script src="ckeditor_l/ckeditor.js"></script>
<div class="container-fluid page-body-wrapper">
<?php include('kabalisidebar2.php') ?>

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                <form class="main-form" id="Editblogform">
                    <div class="row">
                        <div class="col-md-12 headerlabel" align="center">Edit Blog </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label >Page URL</label>                    
                            <input type="text" class="form-control"  name="pagename" style="width:489px;" id="pagename" style="form-control" value="<?=$row['pagename']?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label >Page Title</label>                    
                            <input type="text" class="form-control"  name="pagetitle" style="width:489px;" id="pagetitle" style="form-control"  value="<?=$row['pagetitle']?>">
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-6">
                            <label >Page description</label>                    
                            <textarea class="form-control"  name="pagedescription" id="pagedescription" style="form-control" ><?=$row['pagedescription']?></textarea>
                        </div> 
                        <div class="col-md-6">
                            <label >Page Keywords</label>                    
                            <textarea class="form-control"  name="keyword" id="keyword" style="form-control" ><?=$row['keyword']?></textarea>
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-3">
                            <label >Blog Category</label>                    
                            <select class="form-control" name="Category" id="Category">
                                <option value="1" <?=$selectcategory1?> >Wedding</option>
                                <option value="2" <?=$selectcategory2?> >Birthday</option>
                            </select>
                        </div>  
                        <div class="col-md-3">
                            <label >Blog Title</label>                    
                            <input type="text" class="form-control"  name="blogtite" id="blogtite" style="form-control"  value="<?=$row['blogtite']?>">
                            <input type="hidden" name="blogid" id="blogid" style="form-control"  value="<?=$row['id']?>">
                        </div>   
                    </div><br>
                    <div class="row">
                        <div class="col-md-12">
                            <label>Blog Content</label>
                            <textarea name="content" id="editor"><?=$row['blogcontent']?></textarea>
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-12" align="center">
                        <button type="button" class="btn btn-primary" onclick="editblog()">Update</button>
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
    CKEDITOR.replace('editor');

    editblog=()=>
    {
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }
        var formData = new FormData(document.getElementById('Editblogform'));
        $.ajax({
            url: 'blog_edit_ajax.php', 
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
                    document.getElementById("Editblogform").reset();
                    window.location.href = "viewblog.php";
                }
                else
                {
                    alert(result.msg);
                    document.getElementById("Editblogform").reset();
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
