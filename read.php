<?php 
// Database connection
include('dbconnection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>View User Details</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<style>
body {
    color: #566787;
    background: #f5f5f5;
    font-family: 'Roboto', sans-serif;
}
.table-responsive {
    margin: 30px 0;
}
.table-wrapper {
    min-width: 800px;
    background: #fff;
    padding: 20px;
    box-shadow: 0 1px 1px rgba(0,0,0,.05);
}
.table-title {
    font-size: 24px;
    margin-bottom: 15px;
}
table.table th, table.table td {
    border-color: #e9e9e9;
    padding: 12px 15px;
}
</style>
</head>
<body>
<div class="container-xl">
    <div class="table-responsive">
        <div class="table-wrapper">
            <div class="table-title">
                <h2>User <b>Details</b></h2>
            </div>
            <table class="table table-bordered">
                <tbody>
                    <?php 
                    $vid = $_GET['viewid'];
                    $ret = mysqli_query($con, "SELECT * FROM tblusers WHERE ID = $vid");
                    while ($row = mysqli_fetch_array($ret)) {
                    ?>
                    <tr>
                        <th>First Name</th>
                        <td><?php echo $row['FirstName']; ?></td>
                        <th>Last Name</th>
                        <td><?php echo $row['LastName']; ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo $row['Email']; ?></td>
                        <th>Mobile Number</th>
                        <td><?php echo $row['MobileNumber']; ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td><?php echo $row['Address']; ?></td>
                        <th>Creation Date</th>
                        <td><?php echo $row['CreationDate']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
