<html>
<head>
    <title>Display</title>
    <style>
        body{
            background: #d071fd;
        }
        table{
            background-color: white;
        }
        th, td{
            padding: 8px;
            /* text-align: center; */
        }
        a{
            text-decoration: none;
            color: blue;
        }
        .update,.delete{
            background: green;
            color: white;
            border: 0;
            outline: none;
            border-radius: 5px;
            height: 26px;
            width: 80px;
            font-weight: bold;
            cursor: pointer;
        }
        .delete{
         background: red;
        }
    </style>
</head>

<?php
include("connection.php");

$query = "SELECT * FROM form";
$data = mysqli_query($conn, $query);

$total = mysqli_num_rows($data);

if($total > 0)
{
?>
<h2 align="center"><mark>Displaying All Records</mark></h2>

<table border="1" cellspacing="7" width="100%">
<tr>
<th width="5%">ID</th>
<th width="8%">First Name</th>
<th width="8%">Last Name</th>
<th width="10%">Gender</th>
<th width="20%">Email</th>
<th width="10%">Phone</th>
<th width="24%">Address</th>
<th width="15%">Operation</th>
</tr>

<?php
while($result = mysqli_fetch_assoc($data))
{
    echo "<tr>
            <td>".$result['id']."</td>
            <td>".$result['fname']."</td>
            <td>".$result['lname']."</td>
            <td>".$result['gender']."</td>
            <td>".$result['email']."</td>
            <td>".$result['phone']."</td>
            <td>".$result['address']."</td>
            <td>
                <a href='update.php?id=".$result['id']."'><input type='submit' value='Update' class='update'></a>

                 <a href='delete.php?id=".$result['id']."'><input type='submit' value='Delete' class='delete'  onclick='return checkdeleted()' ></a>
            </td>
          </tr>";
}
?>
</table>


<?php
}
else
{
    echo "<h2 align='center'>No records found</h2>";
}
?>
</html>
<script>
function checkdeleted()
{
    return confirm('Are you sure you want to delete this data?');
}
</script>