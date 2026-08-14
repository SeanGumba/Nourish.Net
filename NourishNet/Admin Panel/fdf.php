<?php
    include("connection.php");
    header("Cache-Control: no-cache, no-store, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Food Donation Form</title>
    <link rel="stylesheet" href="fdfstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>
    <div class="container">
        <header>
        <img src="images/logo(cropped).png" alt="Organization Logo" class="logo">
        <h1>FOOD DONATION FORM</h1>
        <!-- Icons on the right side -->
        <div class="header-icons">
        <a href="/User Panel/index.html">
            <i class="fas fa-home"></i>

        </a>            
        <i class="fas fa-info-circle" id="info-icon"></i>

        </div>
        </header>
        
        <main>
        <h4 id="enter-details">Enter Your Details</h4><br><br>

            <div class="form-progress">
                
                <div class="progress-step active">Donor Details</div>
                <div class="progress-step">Donation Details</div>
                <div class="progress-step">Confirmation</div>
            </div>
            
            <form id="donationForm" action="formdata.php" method="post">
                <div class="form-step active">
                    <div class="form-group">
                        <label for="name">Full Name:</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" placeholder="e.g., john.doe@gmail.com"required>
                    </div>
                    <div class="form-group">
                        <label for="donorLocation">Location of Donor:</label>
                        <select id="donorLocation" name="donorLocation" required>
                            <option value="">Select donor location</option>
                            <option value="Alangilan">Alangilan</option>
                            <option value="Calicanto">Calicanto</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="donationPlace">Place to Donate:</label>
                        <select id="donationPlace" name="donationPlace" required disabled>
                            <option value="">Select donor location first</option>
                        </select>
                    </div>
                    <button type="button" class="btn next-step">Next</button>
                </div>
                
                <div class="form-step">
                    <div class="form-group">
                        <label for="pickup-date">Preferred Pickup Date:</label>
                        <input type="date" id="pickup-date" name="pickup-date" required>
                    </div>
                    <div class="form-group">
                        <label for="time">Preferred Time:</label>
                        <input type="text" id="time" name="time"  placeholder="e.g., 10:30 AM" required>
                    </div>
                    <div class="form-group">
                        <label for="foodType">Food Type:</label>
                        <select id="foodType" name="foodType" required>
                            <option value="">Select a food type</option>
                            <option value="CannedGoods">Canned Goods</option>
                            <option value="Rice">Rice</option>
                            <option value="InstantNoodles">Instant Noodles</option>
                            <option value="BiscuitsandCrackers">Biscuits and Crackers</option>
                            <option value="PowderedMilkorCoffee">Powdered Milk or Coffee</option>
                            <option value="InstantOatmealorPorridge">Instant Oatmeal or Porridge</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity:</label>
                        <select id="quantity" name="quantity" required disabled>
                            <option value="">Select a food type first</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="expiration">Expiration Date:</label>
                        <input type="date" id="expiration" name="expiration" required>
                    </div>
                    <button type="button" class="btn prev-step">Previous</button>
                    <button type="button" class="btn next-step">Next</button>
                </div>
                
                <div class="form-step">
                    <h2>Confirm Your Donation:</h2><br>
                    <div id="confirmationDetails"></div><br>
                    <button type="button" class="btn prev-step">Previous</button>
                    <input type="submit" class="btn"></button>
                </div>
            </form>
            <div id="info-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div class="icon-container">
          <i class="fas fa-info-circle"></i> <!-- Question mark icon -->
      </div>
        <h2>Suggested Foods</h2><br>
        <ul>
          <li>
              <h3>1. Canned Goods</h3>
              Accepted canned goods include popular brands such as Purefoods, Century Tuna, 555 Sardines, and Argentina Corned Beef. These items are ideal for long-term storage and provide essential protein and nutrients.
          </li>
          <li>
              <h3>2. Rice</h3>
              We accept any brand of rice, including Sinandomeng, Golden Phoenix, and Angelica Rice. Rice is a staple in Filipino households, making it a valuable addition to any relief package.
          </li>
          <li>
              <h3>3. Instant Noodles</h3>
              Commonly accepted brands for instant noodles include Lucky Me!, Pancit Canton, and Nissin Cup Noodles. These are quick to prepare and provide a convenient meal option for families.
          </li>
          <li>
              <h3>4. Biscuits and Crackers</h3>
              We accept biscuits and crackers from brands like SkyFlakes, Fita, Magic Flakes, and Hansel. These items are easy to distribute and provide a quick snack option.
          </li>
          <li>
              <h3>5. Powdered Milk or Coffee</h3>
              Accepted powdered milk and coffee brands include Bear Brand, Nido, Kopiko, and Nescafé. These provide a source of calcium and caffeine, perfect for daily consumption.
          </li>
          <li>
              <h3>6. Instant Oatmeal or Porridge</h3>
              Popular brands such as Quaker Oats and Energen are accepted for instant oatmeal and porridge donations. These are nutritious options that are easy to prepare and suitable for all ages.
          </li>
      </ul>
    </div>
</div>
        
        
        </main>
        
        
    </div>

    <script src="fdfscript.js"></script>
</body>
</html>