<!-- Database connection -->
<?php
    include("connection.php");
    $sql = "SELECT * FROM dhistory";
    $result = mysqli_query($connect, $sql);
    $amount = "SELECT * FROM donquan";
    $amount = mysqli_query($connect, $amount);
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Admin Panel</title>
      <link rel="stylesheet" href="style.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
      <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
    </head>
   
   
   
    <body>
    
      <div class="container">
        

      <!-- SIDEBAR NAVIGATION -->
        <nav>
          <ul>
            <li><a href="#" class="logo">
              <img src="images/logo.png">
              <span class="nav-item">Admin</span>
            </a></li>
            
            <br><br><br><br>
            <li><a href="#dashboard">
              <i class="fas fa-clipboard-check"></i>
              <span class="nav-item">Screening </span>
            </a></li>
            
            <li><a href="#food-stock" id="food-stock-link">
                <i class="fas fa-box"></i>
                <span class="nav-item">Food Stock</span>
            </a></li>
            
            
            <li><a href="#food-donate">
              <i class="fas fa-hands-helping"></i>
              <span class="nav-item">Food Donate</span>
            </a></li>
            
            <li><a href="#donation-status">
              <i class="fas fa-info-circle"></i>
              <span class="nav-item">Donation Status</span>
            </a></li>

            <li><a href="https://mail.google.com/mail/u/2/#inbox" target="_blank">
              <i class="fas fa fa-envelope"></i>
              <span class="nav-item">Check Requests</span>
            </a></li>
            
            <li><a href="#" class="logout">
              <i class="fas fa-sign-out-alt"></i>
              <span class="nav-item">Log out</span>
            </a></li>
            
          </ul>
        </nav>

        
    <!-- END OF SIDEBAR NAVIGATION -->
    
      <section class="main" id="dashboard">
          <div class="main-top">
            <br><br>
            <h1 class="section-title">Food Donation Screening</h1>
          </div>
          
      
        <!-- START OF FOOD SCREENING TABLE-->
          
          <section class="screening">
            <div class="screening-list">
              <div class="donation-list-title"><h1>Donation List</h1></div>
              <div class="searchbar">
                <input type="search" placeholder="Search name..." id="searchInput">
                <i class="fas fa-search search-icon"></i>
              </div>
              <br>
              <table class="table" id="dataTable">
                <thead>
                  <tr>
                    <th>Fullname</th>
                    <th>Email</th>
                    <th>Donor Location</th>
                    <th>Place to Donate</th>
                    <th>Pickup Date</th>
                    <th>Pickup Time</th>
                    <th>Food Type</th>
                    <th>Quantity</th>
                    <th>Expiration</th>
                    <th>Recieved</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                            <td>" . $row['fullname'] . "</td>
                            <td>" . $row['email'] . "</td>
                            <td>" . $row['donorloc'] . "</td>
                            <td>" . $row['placetodonate'] . "</td>
                            <td>" . $row['pickupdate'] . "</td>
                            <td>" . $row['pickuptime'] . "</td>
                            <td class='foodtype1'>" . $row['foodtype'] . "</td>
                            <td class='quantity1'>" . $row['quantity'] . "</td>
                            <td>" . $row['expiration'] . "</td>
                            <td>" . "<button class='acceptrecievedbutton' id='accept' data-id=\"{$row['history_id']}\">&nbsp;&nbsp;✅&nbsp;&nbsp;</button>
                             <button class='rejectrecievedbutton' id='reject' data-id=\"{$row['history_id']}\">&nbsp;&nbsp;❌&nbsp;&nbsp;</button>" . "</td>
                            </tr>";
                        }
                      } else {
                          echo "<tr><td colspan='3'>No records found</td></tr>";
                      }
                      if (isset($_POST['history_id'], $_POST['action'])) {
                        $history_id = (int)$_POST['history_id'];
                        $action = $_POST['action'];
                        $foodtype = $_POST['foodtype111'];
                        $quantity = $row[$foodtype] + (int)$_POST['quantity111'];
                  
                        if ($action == 'accept') {
                          $sql1 = "UPDATE donquan SET $foodtype = $foodtype + $quantity WHERE foodtypeid = 1";
                          $sql2 = "DELETE FROM dhistory WHERE history_id = $history_id";
                          mysqli_query($connect, $sql1);
                          mysqli_query($connect, $sql2);

                        } else if ($action == 'reject') {
                          $sql = "DELETE FROM dhistory WHERE history_id = $history_id";
                          mysqli_query($connect, $sql);
                        }
                      }
                  ?>
                </tbody>
              </table>
            </div>
          </section>
          
          <!-- END OF FOOD SCREENING TABLE-->
          <!-- START OF FOOD STOCK-->
          <?php 
          $row = $amount->fetch_assoc(); 
          
          ?>
          <br><br>
          <section class="food-stock" id="food-stock">
            <div class="food-stock-list">
                <h1 class="section-title">Food Stock Inventory</h1><br>
                <div class="users">
                    <div class="card">
                      <img src="images/canned-food-svgrepo-com.svg">
                      <br>
                      <h1>Canned Goods</h1>
                      <p> Amount by can</p>
                      
                      <div class="per">
                        <table>
                          <tr>
                            <td><?php 
                            echo "<span>" . $row['CannedGoods'] . " cans</span>";
                            ?></td>
                          </tr>
                        </table>
                      </div>
                      <br>
                    </div>

                    <div class="card">
                      <img src="images/sack-svgrepo-com.svg">
                      <br>
                      <h1>Cultivated Rice</h1>
                      <p> Amount by Kilograms</p>
                    
                      <div class="per">
                        <table>
                          <tr>
                            <td><?php 
                              echo "<span>" . $row['Rice'] . " Kg</span>";
                            ?></td>
                          </tr>
                        </table>
                      </div>
                      <br>
                   
                    </div>
                    
                    <div class="card">
                      <img src="images/noodles-svgrepo-com.svg">
                      <br>
                      <h1>Instant Noodles</h1>
                      <p> Amount by pack</p>
                      
                      <div class="per">
                        <table>
                          <tr>
                            <td><?php 
                              echo "<span>" . $row['InstantNoodles'] . " packs</span>";
                            ?></td>
                          </tr>
                        </table>
                      </div>
                      <br>

                    </div>
                    
                    
                    <div class="card">
                      <img src="images/cookies-biscuits-food-svgrepo-com.svg">
                      <br>
                      <h1>Biscuits and Crackers</h1>
                      <p> Amount by Pack</p>

                    <div class="per">
                        <table>
                          <tr>
                            <td><?php 
                              echo "<span>" . $row['BiscuitsandCrackers'] . " packs</span>";
                            ?></td>
                          </tr>
                        </table>
                      </div>
                      <br>
                    </div>


                    <div class="card">
                      <img src="images/beverage-drink-milk-svgrepo-com.svg">
                      <br>
                      <h1>Powdered Milk & Coffee</h1>
                      <p> Amount by Pack</p>

                      
                     <div class="per">
                        <table>
                          <tr>
                            <td><?php 
                              echo "<span>" . $row['PowderedMilkorCoffee'] . " packs</span>";
                            ?></td>
                          </tr>
                        </table>
                      </div>
                      <br>
        
                    </div>

                    <div class="card">
                      <img src="images/cereals-svgrepo-com.svg">
                      <br>
                      <h1>Instant Oatmeal & Porridge</h1>
                      <p> Amount by pack</p>
                      
                      <div class="per">
                        <table>
                          <tr>
                            <td><?php 
                              echo "<span>" . $row['InstantOatmealorPorridge'] . " packs</span>";
                            ?></td>
                          </tr>
                        </table>
                      </div>
                      <br>
                    </div>
                    
                  </div>
            </div>
        </section>

        <!-- END OF FOOD STOCK-->




            <!-- START OF FOOD DONATE -->
           
            <br><br>
            <section class="food-donate" id="food-donate">
              <h1 class="section-title"> Donate to Organization</h1> <br>

              <div class="container">
                
                <div class="row">
                  
                  <div class="col-md-7">
                    
                  <div class="heading6">Donate To<span> Organizations </span></div><br>

                  <div class="dropdown-box">
                    <select class="form-control" aria-label="Select Organization" id="orgdropdown">
                      <option selected disabled>Select Organization</option>
                      <option value="FeedingHope Foundation">FeedingHope Foundation</option>
                      <option value="BlessedMeals Network">BlessedMeals Network</option>
                      <option value="ShareTheLove Initiative">ShareTheLove Initiative</option>
                      <option value="NourishBridge Alliance">NourishBridge Alliance</option>
                      <option value="FoodForAll Collective">FoodForAll Collective</option>
                    </select>
                  </div><br>

                 
                  <div class="dropdown-box">
                    <select id="foodTypeSelect" class="form-control" aria-label="Select Type of Food">
                      <option selected disabled>Select Type of Food</option>
                      <option value="CannedGoods">Canned Goods</option>
                      <option value="Rice">Rice</option>
                      <option value="InstantNoodles">Instant Noodles</option>
                      <option value="BiscuitsandCrackers">Biscuits and Crackers</option>
                      <option value="PowderedMilkorCoffee">Powdered Milk or Coffee</option>
                      <option value="InstantOatmealorPorridge">Instant Oatmeal or Porridge</option>
                    </select>
                  </div><br>

                    <div class="dropdown-box">
                      <select id="quantitySelect" class="form-control" aria-label="Select Quantity">
                        <option selected disabled>Select Food Quantity</option>
                      </select>
                    </div><br>

                  <button id="fooddonate-btn">Send Donation </button>
                      <?php
                      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        if (isset($_POST['tof'], $_POST['qof'])) {
                          $tof = $_POST['tof'];
                          $qof = $_POST['qof'];
                          $currentquantity = $row[$tof];
                          echo "tof: $tof, qof: $qof";
                          $testql = "UPDATE donquan SET $tof =$currentquantity - $qof WHERE foodtypeid = 1";
                          mysqli_query($connect, $testql);
                          if ($row[$tof] < 0) {
                            $testql = "UPDATE donquan SET $tof = 0 WHERE foodtypeid = 1";
                            mysqli_query($connect, $testql);
                          }
                        } else {
                          echo "tof: $tof, qof: $qof";
                        }
                      }
                      ?>
                </div>
               
                <div class="col-md-5" id="col">
                  <h2>ORGANIZATIONS' CONTACTS</h2>
                  <p><i class="fas fa-envelope"></i> feedinghopef@gmail.com </p>
                  <p><i class="fas fa-envelope"></i> blessedmealsn@gmail.com </p>
                  <p><i class="fas fa-envelope"></i> sharetheloveini@gmail.com </p>
                  <p><i class="fas fa-envelope"></i> nourishbridgea@gmail.com </p>
                  <p><i class="fas fa-envelope"></i> foodforallcol@gmail.com </p>      
                </div>
              </div>
            </div>

            </section>
          
            <!-- END OF FOOD DONATE SECTION-->

            <!-- START OF DONATION STATUS TABLE-->
          <br><br>
          <section class="donation-status" id="donation-status">
            <h1 class="section-title"> Donation Status </h1> <br>
            <div class="donation-status-list">
              <table class="table" id="dataTable2">
                <thead>
                  <tr>
                    <th>Organization</th>
                    <th>Type of Food Donated</th>
                    <th>Food Quantity</th>
                    <th>View Status</th>
                    <th>Set Status</th>


                  </tr>
                </thead>
                <tbody>
                  <div class="searchbar">
                  <input type="search" placeholder="Sort Status by..." id="searchInput2">
                  <i class="fas fa-search search-icon"></i>
                  </div>
                  <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                      if (isset($_POST['dummytofvalue'], $_POST['orgval'], $_POST['amountdonated'])){
                        $orgval = $_POST['orgval'];
                        $dummytofvalue = $_POST['dummytofvalue'];
                        $amount = $_POST['amountdonated'];
                        $testql1 = "INSERT INTO pending (Organization, Typeoffooddonated, FoodQuantity) VALUES ('$orgval', '$dummytofvalue', '$amount')";
                        mysqli_query($connect, $testql1); 
                      }

                      else if (isset($_POST['setstatus'], $_POST['status_id'])){
                        $setstatus = $_POST['setstatus'];
                        $status_id = $_POST['status_id'];
                        $testql2 = "UPDATE pending SET Status = '$setstatus' WHERE pending_id = $status_id";
                        mysqli_query($connect, $testql2);

                      } else {
                        echo "Error";
                      }
                    }

                    $populatepending = "SELECT * FROM pending";
                    $pending = mysqli_query($connect, $populatepending);
                    if ($pending->num_rows > 0) {
                      while ($row = $pending->fetch_assoc()) {
                        echo "<tr class='hidethistr'>
                        <td>" . $row['Organization'] . "</td>
                        <td>" . $row['Typeoffooddonated'] . "</td>
                        <td>" . $row['FoodQuantity'] . "</td>
                        <td>" . "<button onclick=\"window.open('https://mail.google.com/mail/u/2/#inbox', '_blank')\">View</button>" . "</td>
                        <td>" . "<select class='statusDropdown' data-id='" . $row['pending_id'] . "'>
                                  <option value='InTransit'" . ($row['Status'] === 'InTransit' ? " selected" : "") . ">In Transit</option>
                                  <option value='Delivered'" . ($row['Status'] === 'Delivered' ? " selected" : "") . ">Delivered</option>
                                  <option value='Cancelled'" . ($row['Status'] === 'Cancelled' ? " selected" : "") . ">Cancelled</option>
                                </select>" . "</td>
                        </tr>";
                      }
                    } else {
                        echo "<tr><td colspan='3'>No records found</td></tr>";
                    }
                  ?>
                </tbody>
              </table>
            </div>
              </section>

            <!-- END OF DONATION STATUS TABLE-->
          
          </section>

      </div>
      <script src="script.js"></script>    
    </body>
</html>