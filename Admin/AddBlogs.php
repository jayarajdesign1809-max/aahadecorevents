
<?php include('kabaliheader.php') ?>
<body>
<div class="container-scroller">
<?php include('kabalisidebar.php') ?>

<div class="container-fluid page-body-wrapper">
<?php include('kabalisidebar2.php') ?>
<!--<script src="https://cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>-->
    <script src="ckeditor_l/ckeditor.js"></script>

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <form class="main-form" id="Addblogform">
                    <div class="row">
                        <div class="col-md-12 headerlabel" align="center">Add Blog </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label >Page URL</label>                    
                            <input type="text" class="form-control"  name="pagename" style="width:489px;" id="pagename" style="form-control" >
                        </div>
                        <div class="col-md-6">
                            <label >Page Title</label>                    
                            <input type="text" class="form-control"  name="pagetitle" style="width:489px;" id="pagetitle" style="form-control" >
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-6">
                            <label >Page description</label>                    
                            <textarea class="form-control"  name="pagedescription" id="pagedescription" style="form-control" ></textarea>
                        </div> 
                        <div class="col-md-6">
                            <label >Page Keywords</label>                    
                            <textarea class="form-control"  name="keyword" id="keyword" style="form-control" ></textarea>
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-3">
                            <label >Blog Category</label>                    
                            <select class="form-control" name="Category" id="Category">
                                <option value="1">Wedding</option>
                                <option value="2">Birthday</option>
                            </select>
                        </div>       
                        <div class="col-md-3">
                            <label >upload Blog Image</label>
                            <input type="file" class="form-control"  name="BlogImage" id="BlogImage" style="form-control" >
                        </div> 
                        <div class="col-md-3">
                            <label >Blog Title</label>                    
                            <input type="text" class="form-control"  name="blogtitle" id="blogtitle" style="form-control" >
                        </div>   
                    </div><br>
                    <div class="row">
                        <div class="col-md-12">
                            <label>Blog Content</label>
                            <textarea name="content" id="editor"></textarea>
                        </div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-12" align="center">
                        <button type="button" class="btn btn-primary" onclick="addblog()">addblog</button>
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
    
    addblog=()=>
    {
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        var formData = new FormData(document.getElementById('Addblogform'));
        $.ajax({
            url: 'Addblog_ajax.php', 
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
                    document.getElementById("Addblogform").reset();
                }
                else
                {
                    alert(result.msg);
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
