<?php include('kabaliheader.php') ?>
<body>
<div class="container-scroller">
<?php include('kabalisidebar.php') ?>

<div class="container-fluid page-body-wrapper">
<?php include('kabalisidebar2.php') ?>
<style>
      #blogcontent {
        width: 489px; /* Fixed width */
        min-height: 100px; /* Minimum height */
        max-height: 200px; /* Maximum height */
        resize: vertical; /* Only allow vertical resizing */
    }
      #pagedescription {
        width: 489px; /* Fixed width */
        min-height: 100px; /* Minimum height */
        max-height: 200px; /* Maximum height */
        resize: vertical; /* Only allow vertical resizing */
    }
      #keyword {
        width: 489px; /* Fixed width */
        min-height: 100px; /* Minimum height */
        max-height: 200px; /* Maximum height */
        resize: vertical; /* Only allow vertical resizing */
    }
</style>
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <form class="main-form"  id="duplicateform">
                    <div class="row">
                        <div class="col-md-12 headerlabel" align="center">Duplicate the Page</div>
                    </div>                    
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-5">
                            <label >City</label>                    
                            <input type="text" class="form-control"  name="pagename" style="width:489px;" id="pagename" style="form-control" >
                        </div>
                        <div class="col-md-3"></div>
                    </div><br>
                   
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-5">
                            <label >Blog Title</label>                    
                            <input type="text" class="form-control"  name="blogtitle" style="width:489px;" id="blogtitle" style="form-control" >
                        </div>
                        <div class="col-md-3"></div>
                    </div><br>
                    
                    
                    
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Blog Content</label>                    
                            <textarea class="form-control"  name="blogcontent" id="blogcontent" style="form-control" ></textarea>
                        </div>        
                        <div class="col-md-3"></div>
                    </div><br>
                     <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-5">
                            <label >Page Title</label>                    
                            <input type="text" class="form-control"  name="pagetitle" style="width:489px;" id="pagetitle" style="form-control" >
                        </div>
                        <div class="col-md-3"></div>
                    </div><br>
                    
                    
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Page description</label>                    
                            <textarea class="form-control"  name="pagedescription" id="pagedescription" style="form-control" ></textarea>
                        </div> 
                        <div class="col-md-3"></div>
                    </div><br>
                    
                    
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <label >Page Keywords</label>                    
                            <textarea class="form-control"  name="keyword" id="keyword" style="form-control" ></textarea>
                        </div>
                        <div class="col-md-3"></div>
                    </div><br>
                    
                    <div class="row">
                        <div class="col-md-12" align="center">
                        <button type="button" class="btn btn-primary" onclick="duplicatepage()">Submit</button>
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
    duplicatepage=()=>
    {

        var formData = new FormData(document.getElementById('duplicateform'));
        $.ajax({
            url: 'duplicate_ajax.php', 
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
                    document.getElementById("duplicateform").reset();
                }
                else
                {
                    alert(result.msg);
                    document.getElementById("duplicateform").reset();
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
