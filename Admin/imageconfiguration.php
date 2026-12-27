<?php include('kabaliheader.php') ?>
<body>
<div class="container-scroller">
<?php include('kabalisidebar.php') ?>

<div class="container-fluid page-body-wrapper">
<?php include('kabalisidebar2.php') ?>
<style>

</style>
<?php
$servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
$username = "u836698313_jayaraj";  // Found in your panel
$password = "Jayaraj@0606"; // You need to check this in your hosting panel
$database = "u836698313_aahadecorevent"; // Found in your panel

$getSlidderdata['image1']='';
$getSlidderdata['image2']='';
$getSlidderdata['image3']='';
$getSlidderdata['image4']='';
$getSlidderdata['image5']='';

$getStorydata['image1']='';
$getStorydata['image2']='';
$getStorydata['image3']='';
$getStorydata['image4']='';
$getStorydata['image5']='';
$getStorydata['image6']='';
$getStorydata['image7']='';
$getStorydata['image8']='';

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

$selectquery = "SELECT COUNT(id) AS total FROM slidderimage WHERE  id=1 ";
$result = $conn->query($selectquery);
$row = $result->fetch_assoc();

if($row['total']>=1)
{
    $slidderqry = "SELECT *  FROM slidderimage WHERE id=1 ";
    $slidderqry = $conn->query($slidderqry);
    $getSlidderdata = $slidderqry->fetch_assoc();

}

$selectstoryquery = "SELECT COUNT(id) AS total FROM storyimage limit 1 ";
$storyresult = $conn->query($selectstoryquery);
$storyrow = $storyresult->fetch_assoc();

if($storyrow['total']>=1)
{
    $storyqry = "SELECT *  FROM storyimage  limit 1";
    $storyqry = $conn->query($storyqry);
    $getStorydata = $storyqry->fetch_assoc();

}

?>
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <form class="main-form"  id="Slidderimageform" >
                    <div class="row">
                        <div class="col-md-12 headerlabel" align="center">Slidder Images</div>
                    </div>                    
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 1</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image1" style="form-control" >
                            
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getSlidderdata['image1']))
                            {
                                ?>
                                <a href="<?=$getSlidderdata['image1']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 2</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image2" style="form-control" >
                        </div>
                        <div class="col-md-3">
                             <br>
                             <?php
                            if(!empty($getSlidderdata['image2']))
                            {
                                ?>
                                <a href="<?=$getSlidderdata['image2']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 3</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image3" style="form-control" >
                        </div>
                        <div class="col-md-3">
                             <br>
                             <?php
                            if(!empty($getSlidderdata['image3']))
                            {
                                ?>
                                <a href="<?=$getSlidderdata['image3']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 4</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image4" style="form-control" >
                        </div>
                        <div class="col-md-3">
                             <br>
                             <?php
                            if(!empty($getSlidderdata['image4']))
                            {
                                ?>
                                <a href="<?=$getSlidderdata['image4']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 5</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image5" style="form-control" >
                        </div>
                        <div class="col-md-3">
                             <br>
                             <?php
                            if(!empty($getSlidderdata['image5']))
                            {
                                ?>
                                <a href="<?=$getSlidderdata['image5']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <br>
                    
                    <div class="row">
                        <div class="col-md-12" align="center">
                        <button type="button" class="btn btn-primary" id="slidderbutton" onclick="slidderimage()">Submit</button>
                        </div>
                    </div>
                    </form>
                    <br><br><hr>
                    <form class="main-form"  id="Storyimageform">
                    <div class="row">
                        <div class="col-md-12 headerlabel" align="center">Story Images</div>
                    </div>                    
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 1</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image1" style="form-control" >
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getStorydata['image1']))
                            {
                                ?>
                                <a href="<?=$getStorydata['image1']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 2</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image2" style="form-control" >
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getStorydata['image2']))
                            {
                                ?>
                                <a href="<?=$getStorydata['image2']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 3</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image3" style="form-control" >
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getStorydata['image3']))
                            {
                                ?>
                                <a href="<?=$getStorydata['image3']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 4</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image4" style="form-control" >
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getStorydata['image4']))
                            {
                                ?>
                                <a href="<?=$getStorydata['image4']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 5</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image5" style="form-control" >
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getStorydata['image5']))
                            {
                                ?>
                                <a href="<?=$getStorydata['image5']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 6</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image6" style="form-control" >
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getStorydata['image6']))
                            {
                                ?>
                                <a href="<?=$getStorydata['image6']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 7</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image7" style="form-control" >
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getStorydata['image7']))
                            {
                                ?>
                                <a href="<?=$getStorydata['image7']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Image 8</label>                    
                            <input type="file" class="form-control"  name="image[]" id="image8" style="form-control" >
                        </div>
                        <div class="col-md-3">
                            <br>
                             <?php
                            if(!empty($getStorydata['image8']))
                            {
                                ?>
                                <a href="<?=$getStorydata['image8']?>" target="_blank"><i class="fa-solid fa-eye"></i></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div><br>
                    
                    <div class="row">
                        <div class="col-md-12" align="center">
                        <button type="button" class="btn btn-primary" id="storybutton" onclick="storyimage()">Submit</button>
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
    slidderimage=()=>
    {
        
       var form = document.getElementById('Slidderimageform');
        var formData = new FormData(form);
        formData.append('type','Slidderimage');
        $.ajax({
            url: 'imageconfiguration_Ajax.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $('#slidderbutton').prop('disabled', true).text('Saving...');
            },
            success: function(response) {
               alert(response);
               $('#slidderbutton').prop('disabled', false).text('Submit');
               location.reload();
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
    }
    storyimage=()=>
    {
        
       var form = document.getElementById('Storyimageform');
        var formData = new FormData(form);
        formData.append('type','storyimage');
        $.ajax({
            url: 'imageconfiguration_Ajax.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $('#storybutton').prop('disabled', true).text('Saving...');
            },
            success: function(response) {
               alert(response);
                $('#storybutton').prop('disabled', false).text('Submit');
                location.reload();
                          
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
    }
</script>
<?php include('kabalifooter.php') ?>
