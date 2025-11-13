<?php
include "connect.php";
if (isset($_POST['delete'])) {
    $first_name = $_POST['first_name'];
    $sql = "DELETE FROM student WHERE first_name = '$first_name'";
    if ($conn->query($sql) ===TRUE) {
        echo "<p style='color:green; text-align:LEFT;'>student delete successfully!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: " . $conn->error . "<p>";
    }
}   
$sql ="SELECT * from student";
$result =$conn->query($sql);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>registered students</title>
        <!DOCTYPE html>
        <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Registered students</title>
                <style>
                    body{
                        front-family: Arial, sans-serif;
                        background: #f9f9f9;
                        padding: 20px;
                    }
                    table {
                        width: 40%;
                        border-collapse: collapse;
                        margin: 15px;
                        background: #fbda;
                        boox-shadow: 0 15px 5px rgba;
                    }
                    h2{
                        text-align:center;
                        color:black;
                    }
                    </style>
                    </body>
                </header>
                </h2>Registered students</h2>
                <?php if ($result->num_rows > 0) {?>
                    <table border="1" cellspacing="0" cellpadding="8">
                        <tr>
                            <th> First_Name</th>
                            <th>Last_Name</th>
                            <th>Sex</th>
                            <th>Action</th>

                </tr>
                <?php while($row = $result-> fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['sex']; ?></td>
               <td>
                <form method="post" action="">
                    <input type="hidden" name="first_name" value="<?php echo $row['first_name'];?>">
                    <button type="submit" name="delete">delete</button>
                </form>
                
                <form method="GET" action ="update.php">
                    <input type="hidden" name="first_name"value="<?php echo $row['first_name'];?>">
                    <button type="submit" class="update-btn" name="update">Update</button>
                    </form>
                </td>
                </tr>
                <?php }?>
                </table>
                <?php } else { ?>
                    <p>no students registed yet.</p>
                    <?php } ?>
                </body>
                    </html>

