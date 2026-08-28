<?php include_once 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="{% static 'css/bootstrap.min.css" rel="stylesheet' %}">
    <link rel=”stylesheet” href=”https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css”>
    <style>
    .container{
  padding:20px;
  width:800px;
  background: rgb(2,0,36);
  background: linear-gradient(90deg, rgba(2,0,36,1) 0%, rgba(9,250,245,0.9512137618719363) 0%, rgba(2,222,252,1) 76%, rgba(0,212,255,1) 100%); 
  box-shadow: 0 5px 10px rgba(0,0,0,.1);
}

table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
</style>
</head>
<body>
<?php
    include('userhome.html');
    ?>
    <div class="container">
<link rel="stylesheet" href="css/admin.css">
        </head>
        <body>
              
<table><tr><th>slot name</th>
<th>Time To</th>
<th>Time From</th>
<th>No of appoinments</th>
<th>Vacant</th>

</tr>
<?php
  $sql = "SELECT * FROM timeslot";
$result = mysqli_query($conn,$sql);

while ($row = mysqli_fetch_array($result)) {
?>
<tr>
    <td><?php echo $row['sloatname']; ?></td>
    <td><?php echo $row['timeto']; ?></td>
    <td><?php echo $row['timefrom']; ?></td>
    <td><?php echo $row['filled']; ?></td>
    <td><?php echo $row['vacant']; ?></td>
    <td><a href="booknow.php?id=<?php echo $row['slot_id'];?>" >Book slot</a></td>
    
</tr>



           
<?php } ?>
</table>
</div>

</div>
    <div>
<script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    
</body>
</html>