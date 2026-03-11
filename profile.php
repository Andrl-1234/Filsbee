<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit;
}

$uid= $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile| FilsBee</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid"><a class="navbar-brand" href="home.php">SHOP</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="logout.php">LOGOUT</a></li>
        </ul>
        </div>
    </nav>

    <div class="container mt-4">
        <h3>Welcome <?php echo $_SESSION['email'];?>!</h3>

        <div class="row mt-4">
            <div class="col-md-6">
                <h5>Your Orders</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?\ $sql= "SELECT orders.id, products.name, orders.quantity, orders.status FROM orders JOIN products ON orders.product_id=products.id WHERE orders.user_id='$uid'";
                        $res=mysqli_query($conn, $sql);
                        while($row = mysqli_fetch_assoc($res)){
                            echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['quantity']}</td>
                            <td>{$row['status']}</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="col-md-6">
                <h5>Your Addresses</h5>
                <ul class="list-group">
                    <?php $res2 =mysqli_query($conn, $sql2);
                    while($row2 = mysqli_fetch_assoc($res2))
                    {
                        echo "<li class='list-group-item'>{$row2['address']}";
                        if($row2['active']==1) echo "<span class='badge bg-success'>Active</span>";
                        echo "</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>