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
                        <div class="col-md-12 headerlabel" align="center">View Landing Page</div>
                    </div>                    <br>
                    <div class="row">
                        <div class="col-md-6" ></div>
                        <div class="col-md-2" ><input type="text" name="LocationId" id="LocationId" class="form-control" placeholder="LocationId"></div>
                        <div class="col-md-3" >
                            <input type="text" name="searchcityname" id="searchcityname" class="form-control" placeholder="Search by city name">
                        </div>
                        <div class="col-md-1" > <button  type="button" class="btn btn-primary" onclick="DisplaylandingpageDetails()"><i class="fa fa-search"></i></button></div>
                    </div><br>
                    <div class="row">
                        <div class="col-sm-12 tableoverflow" >
                            <table class="table">
                                <tr>
                                    <td>S.No</td>
                                    <td>Location Id</td>
                                    <td>Location Name</td>
                                    <td>Page Title</td>
                                    <td>Edit</td>
                                    <td>Delete</td>
                                </tr>
                                <tbody id="Displaytbody">
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-container">
                            <!--<div class="col-md-1">-->
                            <!--<select id="perPage" class="form-control">-->
                            <!--    <option value="10" selected>10</option>-->
                            <!--    <option value="20">20</option>-->
                            <!--</select>-->
                            <!--</div>-->
                            
                            <div class="pagination">
                                <button type="button" onclick="changePage(1)" class="page-btn">&laquo;</button>
                                <div id="pagination-buttons"></div>
                                <button  type="button"onclick="changePage(totalPages)" class="page-btn">&raquo;</button>
                            </div>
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
     let skip = 0;
    let limit = 10;
    let totalcount = 0;
    let currentPage = 1;
    let totalPages = 1;
    
    DisplaylandingpageDetails=()=>
    {  
        var LocationId=$('#LocationId').val();
        var searchcityname=$('#searchcityname').val();
        $('#Displaytbody').empty();
        $.ajax({
            url: 'DisplaylandingpageDetails.php',
            action: 'POST',
            method: 'POST',
            type: 'POST',
            data: {"skip":skip,"limit":limit,"searchcityname":searchcityname,"LocationId":LocationId,"type":"View"},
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
                        '<td colspan="5">No Data</td>'+
                        '<td></td>'+
                    '</tr>');	
                }
                renderPagination();
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
    }
    DisplaylandingpageDetails();
    function fninsert_row(Mappeddata,i)
    {        
         let serialNumber = ((currentPage - 1) * limit) + i + 1;
        $('#Displaytbody').append('<tr >'+        
        '<td>'+serialNumber+'</td>'+
        '<td>'+Mappeddata.id+'</td>'+
        '<td>'+Mappeddata.pagename+'</td>'+
        '<td>'+Mappeddata.pagetitle+'</td>'+
        '<td> <a href="EditLandingpage.php?id='+Mappeddata.id+'"  style="cursor:pointer;" target="_blank"><i class="fa-solid fa-pen-to-square"></i></a> </td>'+
        '<td> <span onclick="deletelandingpage('+Mappeddata.id+')" style="color:red;cursor:pointer;"><i class="fa fa-trash"></i></span> </td>'+
        '</tr>');	
    }
    function renderPagination() {
        let paginationButtons = document.getElementById("pagination-buttons");
        paginationButtons.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
            let button = document.createElement("button");
            button.innerText = i;
             button.type = "button";
            button.classList.add("page-number");
            if (i === currentPage) {
                button.classList.add("active");
            }
            button.onclick = function () {
                changePage(i);
            };
            paginationButtons.appendChild(button);
        }
    }
    function changePage(page) {
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        skip = (page - 1) * limit;
        DisplaylandingpageDetails();
    }
    deletelandingpage=(landingpageid)=>
    {
        if(confirm('Are you sure you want to delete the record'))
        {
             $.ajax({
            url: 'DisplaylandingpageDetails.php',
            action: 'POST',
            method: 'POST',
            type: 'POST',
            data: {"landingpageid":landingpageid,"type":"Delete"},
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
            success: function(response) {
                var result=JSON.parse(response);
                status = result.status;
                
                if(status)
                {
                    alert(result.message);
                    let skip = 0;
                    let limit = 10;
                    let totalcount = 0;
                    let currentPage = 1;
                    let totalPages = 1;
                    DisplaylandingpageDetails();
                }
                else
                {
                    alert(result.message);
                }
                renderPagination();
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
        }
       
    }
</script>
<?php include('kabalifooter.php') ?>
