<?php include('kabaliheader.php') ?>
<body>
<div class="container-scroller">
<?php include('kabalisidebar.php') ?>

<div class="container-fluid page-body-wrapper">
<?php include('kabalisidebar2.php') ?>

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <form class="main-form" id="Addblogform">
                    <div class="row">
                        <div class="col-md-12 headerlabel" align="center">View Blogs</div>
                    </div>                    
                    <div class="row">
                        <div class="col-sm-12 tableoverflow" >
                            <table class="table">
                                <tr>
                                    <td>S.no</td>
                                    <td>Category</td>
                                    <td>blogtite</td>
                                    <td>Edit</td>
                                </tr>
                                <tbody id="Displaytbody">
                                </tbody>
                            </table>
                        </div>
                    </div><br>
                </div>
            </div>
        </div>
    <!-- content-wrapper ends -->
    </div>
        
</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script>
    DisplayblogDetails=()=>
    {  
        limit=10;
        skip='';
        $('#Displaytbody').empty();
        $.ajax({
            url: 'DisplayblogDetails.php',
            action: 'POST',
            method: 'POST',
            type: 'POST',
            data: {"skip":skip},
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
            success: function(response) {
                var result=JSON.parse(response);
                totalcount = result.totalcount;
                totalPages = Math.ceil(totalcount / limit);
               // var totalcount=result.totalcount;         
                if(totalcount>=1)
                {
                    let responsedata = Array.isArray(result.DATA) ? result.DATA : [result.DATA];
                    for (i = 0; i < responsedata.length; i++) {
                        fninsert_row(responsedata[i], i);
                    }
                }
                else
                {
                    $('#Displaytbody').append('<tr >'+        
                        '<td colspan="4">No Data</td>'+
                        '<td></td>'+
                    '</tr>');	
                }
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
    }
    DisplayblogDetails();
    function fninsert_row(Mappeddata,i)
    {        
        let categoryText = '';
    
        if (Mappeddata.Category == 1) {
            categoryText = 'Wedding';
        } else if (Mappeddata.Category == 2) {
            categoryText = 'Birthday';
        }
        
        $('#Displaytbody').append('<tr >'+        
        '<td>'+i+1+'</td>'+
        '<td>' + categoryText + '</td>' +
        '<td>'+Mappeddata.blogtite+'</td>'+
        '<td> <a href="Editblog.php?id='+Mappeddata.id+'"><i class="fa-solid fa-pen-to-square"></i></a> </td>'+
        '</tr>');	
    }
</script>
<?php include('kabalifooter.php') ?>
