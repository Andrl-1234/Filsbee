  <?php
 session_start();
 include 'db.php';
 if(!isset($_SESSION['user_id'])){
         header("Location: login.html");
         exit;
 }
 $uid = $_SESSION['user_id'];
 include 'header.php';
 ?>
 <div class="container mt-4">
         <h2 class="mb-4 text-center">Our Products</h2>
         <div class="row">
                 <?php
              $sql = "SELECT * FROM products";
                 $res = mysqli_query($conn, $sql);
                 while($row = mysqli_fetch_assoc($res)){
                       echo '<div class="col-md-4 mb-4">
                                 <div class="card h-100 shadow-sm>
                                         <img src="assets/images/'.$row['image'].'" class="card-img-top" alt="'.$row['name'].'">
                                         <div class="card-body d-flex flex-column">
                                             <h5 class="card-title">'.$row['name'].'</h5>
                                                   <p class="card-text">$'.$row['price'].'</p>
                                                   <form action="add_to_cart.php" method="POST" class="mt-auto">
                                                         <input type="hidden" name="product_id" value="'.$row['id'].'">
                                                         <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
                                       <button type="submit" class="btn btn-primary w-100">Add to Cart</button> 
                                                 </form>
                                     </div>
                             </div>
                        </div>';
}
                ?>
         </div>
 </div>
 <?php include 'footer.php'; ?>