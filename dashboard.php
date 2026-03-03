<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/v/bs5/dt-2.3.7/datatables.min.css" rel="stylesheet">

    <link href="assets/css/styles.css" rel="stylesheet">
</head>



<body>

<div class="sidebar">
    <h4><i class="bi bi-speedometer2"></i> Dashboard</h4>
    <a href="#"><i class="bi bi-house-door"></i> Home</a>
    <a href="#" class="active"><i class="bi bi-people"></i> Customers</a>
    <a href="#"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>



<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Customer Dashboard</h5>
        <button id="addRecordBtn" class="btn btn-success rounded-pill px-4"
            data-bs-toggle="modal"
            data-bs-target="#customerModal">
            <i class="bi bi-plus-lg"></i> Add Record
        </button>
    </div>


<!-- <?php

    require_once __DIR__ . '/config/db.php';

    
    $userRecord = db_find_row(
        "SELECT * FROM customers WHERE id = ?",
        'i',
        [41]
    );

   

   if ($userRecord) {
       echo "The selection from a single row is: " . $userRecord['name'] . ' ' . $userRecord['email'] . ' ' . $userRecord['phone'] ."<br>";
   }

   $customers = db_multi_find_row("SELECT * FROM customers");

    foreach ($customers as $c) {
    echo "Selection from multipul row are:" . $c['name'] . "<br>";
    }
?> -->

    <div id="alertPlaceholder" class="mt-3"></div>

    <div class="customer-card">
        <h5 class="mb-3">Customer List</h5>

        <table id="customerTable" class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th width="150">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>


<div class="modal fade" id="customerModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">

            <div class="modal-header">
                <h5 class="modal-title">Add Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="customerForm">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Name" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                    <input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>

                    <button type="button" id="saveBtn" class="btn btn-success w-100 rounded-pill">
                        Save Customer
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>






<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/v/bs5/dt-2.3.7/datatables.min.js"></script>

<script>
$(document).ready(function(){

   
    var customerModal = new bootstrap.Modal(document.getElementById('customerModal'));

    
    var table = new DataTable('#customerTable', {
        ajax: {
            url: "ajax/fetch.php",
            dataSrc: "data"
        },
        columns: [
            { data: "id" },
            { data: "name" },
            { data: "email" },
            { data: "phone" },
            {
                data: null,
                render: function(data){
                    return `
                        <button class="btn btn-sm btn-outline-warning rounded-pill edit" data-id="${data.id}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger rounded-pill delete" data-id="${data.id}">
                            <i class="bi bi-trash"></i>
                        </button>
                    `;
                }
            }
        ]
    });

   
    $(document).on('click', '#addRecordBtn', function(){
        $("#customerForm")[0].reset();
        $("#saveBtn").removeAttr("data-id").text("Save Customer");
        $(".modal-title").text("Add Customer");
    });

// insert or update     
    $("#saveBtn").click(function(){

        var id = $(this).attr("data-id");
        var name = $("input[name='name']").val().trim();
        var email = $("input[name='email']").val().trim();
        var phone = $("input[name='phone']").val().trim();

        if(!name || !email || !phone){
            showAlert('Please fill in all fields.', 'danger');
            return;
        }

        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailPattern.test(email)){
            showAlert('Please enter a valid email address.', 'danger');
            return;
        }

        var formData = $("#customerForm").serialize();
        var url = id ? "ajax/update.php" : "ajax/insert.php";

        if(id){
            formData += "&id=" + id;
        }

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            success: function(response){
                var res;
                try{
                    res = (typeof response === 'object') ? response : JSON.parse(response);
                }catch(e){
                    res = {success: false, message: 'Unexpected server response.'};
                }

                if(res.success){
                    customerModal.hide();
                    $("#customerForm")[0].reset();
                    $("#saveBtn").removeAttr("data-id").text("Save Customer");
                    $(".modal-title").text("Add Customer");
                    table.ajax.reload();
                    showAlert(res.message || 'Success', 'success');
                } else {
                    showAlert(res.message || 'An error occurred.', 'danger');
                }
            },
            error: function(){
                showAlert('Request failed.', 'danger');
            }
        });

    });

    // DELETE
    $(document).on("click", ".delete", function(){
    
        var id = $(this).data("id"); 

        if(confirm("Are you sure you want to delete?")){
            $.ajax({
                url: "ajax/delete.php",
                type: "POST",
                data: {id:id},
                success: function(response){
                    var res;
                    try{
                        res = (typeof response === 'object') ? response : JSON.parse(response);
                    }catch(e){
                        res = {success: false, message: 'Unexpected server response.'};
                    }

                    if(res.success){
                        table.ajax.reload();
                        showAlert(res.message || 'Record deleted.', 'success');
                    } else {
                        showAlert(res.message || 'Delete failed.', 'danger');
                    }
                },
                error: function(){
                    showAlert('Delete request failed.', 'danger');
                }
            });
        }
    });

    // EDIT
    $(document).on("click", ".edit", function(){
     
        var id = $(this).data("id");

        $.ajax({
            url: "ajax/fetch.php",
            type: "POST",
            data: {id:id},
            dataType: "json",
            success: function(data){
                $(".modal-title").text("Edit Customer");
                $("input[name='name']").val(data.name);
                $("input[name='email']").val(data.email);
                $("input[name='phone']").val(data.phone);
                $("#saveBtn").attr("data-id", id).text("Update Customer");
                customerModal.show();
            }
        });
    });

    
    function showAlert(message, type){
        var wrapper = document.createElement('div');
        wrapper.innerHTML = [
          `<div class="alert alert-${type} alert-dismissible fade show" role="alert">`,
          `${message}`,
          `<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`,
          `</div>`
        ].join('');

        var placeholder = document.getElementById('alertPlaceholder');
        if(placeholder) placeholder.append(wrapper);

        
        setTimeout(function(){
            var alert = bootstrap.Alert.getOrCreateInstance(wrapper.querySelector('.alert'));
            alert.close();
        }, 2000);
    }
});
</script>

</body>
</html>