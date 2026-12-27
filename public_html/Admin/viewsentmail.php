<?php include('kabaliheader.php') ?>
<body>
<div class="container-scroller">
<?php include('kabalisidebar.php') ?>

<div class="container-fluid page-body-wrapper">
<?php include('kabalisidebar2.php') ?>
<style>

</style>
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <!--<div class="row">-->
                    <!--    <div class="col-md-12 headerlabel" align="center">View Landing Page</div>-->
                    <!--</div>    -->
                    <div class="row">
                        <div class="col-md-3" ><input type="date" name="fromdate" id="fromdate" class="form-control" placeholder="fromdate"></div>
                        <div class="col-md-3" ><input type="date" name="todate" id="todate" class="form-control" placeholder="todate"></div>
                        <div class="col-md-3" ><input type="text" name="phonenumber" id="phonenumber" class="form-control" placeholder="phone number"></div>
                        <div class="col-md-3" ><input type="text" name="email" id="email" class="form-control" placeholder="email id"></div>
                    </div><br>
                    <div class="row">
                        <div class="col-md-12" align="center"> 
                            <button  type="button" class="btn btn-primary" onclick="DisplaysentmailDetails()"><i class="fa fa-search"></i> Search</button>&nbsp;
                            <button  type="button" class="btn btn-primary" onclick="downloadsentmail()"><i class="fa fa-download"></i> Download</button>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-body">
                    <form class="main-form" id="Addblogform">
                    <div class="row">
                        <div class="col-md-12 headerlabel" align="center">View Sent Mails</div>
                    </div>       
                    <div class="row">
                        <div class="col-sm-12 tableoverflow" >
                            <table class="table">
                                <tr>
                                    <td>S.No</td>
                                    <td>Name</td>
                                    <td>Phone Number</td>
                                    <td>Email</td>
                                    <td>Event</td>
                                    <td>Service</td>
                                    <td class="kkk">Message</td>
                                    <td>Event Date</td>
                                    <td>Date and Time</td>
                                </tr>
                                <tbody id="Displaytbody">
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-container">
                            <div class="col-md-1">
                            <select id="perPage" class="form-control">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="20">20</option>
                            </select>
                            </div>
                            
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
    let limit = 5;
    let totalcount = 0;
    let currentPage = 1;
    let totalPages = 1;
    
    DisplaysentmailDetails=()=>
    {  
        var fromdate=$('#fromdate').val();
        var todate=$('#todate').val();
        var phonenumber=$('#phonenumber').val();
        var email=$('#email').val();
        $('#Displaytbody').empty();
        $.ajax({
            url: 'DisplaysentmailDetails.php',
            action: 'POST',
            method: 'POST',
            type: 'POST',
            data: {"skip":skip,"limit":limit,"fromdate":fromdate,"todate":todate,"phonenumber":phonenumber,"email":email,"type":"View"},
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
                        '<td colspan="9">No Data</td>'+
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
    DisplaysentmailDetails();
    function fninsert_row(Mappeddata,i)
    {       
         let serialNumber = ((currentPage - 1) * limit) + i + 1;
        $('#Displaytbody').append('<tr >'+        
        '<td>'+serialNumber+'</td>'+
        '<td>'+Mappeddata.name+'</td>'+
        '<td>'+Mappeddata.phone+'</td>'+
        '<td>'+Mappeddata.email+'</td>'+
        '<td>'+Mappeddata.event+'</td>'+
        '<td>'+Mappeddata.service+'</td>'+
        '<td >'+Mappeddata.message+'</td>'+
        '<td >'+Mappeddata.eventdate+'</td>'+
        '<td>'+Mappeddata.datentime+'</td>'+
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
        DisplaysentmailDetails();
    }
    downloadsentmail=()=>
    {
        var fromdate=$('#fromdate').val();
        var todate=$('#todate').val();
        var phonenumber=$('#phonenumber').val();
        var email=$('#email').val();
        
        const url = "downloadsentmail.php";
        const params = new URLSearchParams({
          fromdate: fromdate,
          todate: todate,
          phonenumber: phonenumber,
          email: email
        });
        
        // Redirect (GET method)
        window.location.href = url + "?" + params.toString();

        // $.ajax({
        //     url: 'downloadsentmail.php',
        //     action: 'POST',
        //     method: 'POST',
        //     type: 'POST',
        //     data: {"fromdate":fromdate,"todate":todate,"phonenumber":phonenumber,"email":email},
        //     headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
        //     success: function(response) {
                
        //     },
        //     error: function(xhr, status, error) {
        //         // Handle errors
        //         console.log(xhr.responseText);
        //     }
        // });
    }
</script>
<?php include('kabalifooter.php') ?>
