<?php
  //php to start session for user after login
  session_start();

  if (!isset($_SESSION['username'])) {
      header("Location: index.php");
      exit();
  }
  $username = $_SESSION['username'];

  $sleepval = 0;
  $waterval = 0;
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard | Stealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="stylesheet" href="./assets/css/dashboard.css" />
  </head>
  <body>
    <nav class="navbar">
      <div class="logo">Stealth</div>
      <ul class="nav-links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="academics.php">Academics</a></li>
        <li><a href="health.php">Health</a></li>
        <li><a href="weekly.html">Calendar</a></li>
        <li id="logout"><a href="logout.php">Logout</a></li>
      </ul>
    </nav>

    <div class="header">
      <h1>Welcome to your student health dashboard.</h1>
      <h2>Let's get some stuff done today.</h2>
    </div>

    <div class="page-content">
      <fieldset id="day-at-a-glance">
        <legend>Today at a Glance</legend>
        <ul class="list-group list-group-horizontal" id="first">
          <li class="list-group-item time">8:00</li>
          <li class="list-group-item event">Comp Org</li>
        </ul>
        <ul class="list-group list-group-horizontal">
          <li class="list-group-item time">10:00</li>
          <li class="list-group-item event">FOCS</li>
        </ul>
        <ul class="list-group list-group-horizontal">
          <li class="list-group-item time">12:00</li>
          <li class="list-group-item event">Lunch</li>
        </ul>
        <ul class="list-group list-group-horizontal">
          <li class="list-group-item time">2:00</li>
          <li class="list-group-item event">Web Sys</li>
        </ul>
        <ul class="list-group list-group-horizontal">
          <li class="list-group-item time">4:00</li>
          <li class="list-group-item event">Workout</li>
        </ul>
        <ul class="list-group list-group-horizontal">
          <li class="list-group-item time">6:00</li>
          <li class="list-group-item event">Dinner</li>
        </ul>
        <ul class="list-group list-group-horizontal">
          <li class="list-group-item time">8:00</li>
          <li class="list-group-item event">Study</li>
        </ul>
        <ul class="list-group list-group-horizontal">
          <li class="list-group-item time">11:00</li>
          <li class="list-group-item event">Bedtime</li>
        </ul>
      </fieldset>

      <div id="everything-else">
        <fieldset id="upcoming-assignments">
          <legend>Upcoming Assignments</legend>

          <?php
          require('config.php');
          $sql = "SELECT * FROM `academics` WHERE user = '" . $username . "';";
          $result = $conn->query($sql);
          console.log($result);
          
          // Check if there are rows returned
          if ($result->num_rows > 0) {
            // if($result->num_rows > 3) {
            //   $counter = 0;
            //   while($counter < 3) {
            //     $row = $result->fetch_assoc()
            //     echo '<section class="assignment">
            //     <h5>' . $row["assignmentName"] . '</h5>
            //     <h6>' . $row["assignmentDate"] . '</h6>
            //   </section>';
            //   }
            //   $counter = $counter + 1;
            // } else {
              while($row = $result->fetch_assoc()) {
                echo '<section class="assignment">
                <h5>' . $row["assignmentName"] . '</h5>
                <h6>' . $row["assignmentDate"] . '</h6>
              </section>';
            //   }
            }
          } else {
              echo "No assignments!";
          }
          // Close the database connection
          $conn->close();
        ?>
        </fieldset>

        <div id="health-section">
          <fieldset id="suggested-workout">
            <legend>Workout</legend>
            <h3>Push Day</h3>
            <ul class="list-group" id="first">
              <li class="list-group-item muscle" id="muscle1">Chest</li>
              <li class="list-group-item muscle" id="muscle2">Shoulders</li>
            </ul>
            <p>Estimated time: 45 minutes</p>
          </fieldset>

          <fieldset id="trackers">
            <legend>Your Trackers</legend>

          <section class="tracker" id="water">
          <h5>Water</h5>
          <div class="count">
            <button class="change-value" onclick="changeValue('water', -1)">-</button>
            <h6><span id="counter-study"><?php echo $waterval; ?></span></h6>
            <button class="change-value" onclick="changeValue('water', 1)">+</button>  
          </div>
          <p id="water-goal">Goal: 8 cups</p>
        </section>

        <section class="tracker" id="sleep">
          <h5>Sleep</h5>
          <div class="count">
            <button class="change-value" onclick="changeValue('sleep', -1)">-</button>
            <h6><span id="counter-study"><?php echo $sleepval; ?></span></h6>
            <button class="change-value" onclick="changeValue('sleep', 1)">+</button>  
          </div>
          <p id="sleep-goal">Goal: 8 hours</p>
        </section>
        <button id="add-tracker" href="health.php">See More</button>
    </div>

    <script src="./assets/scripts/dashboard.js"></script>
  </body>
  <footer>
      <p>
        Morgan Myers | Emily Goldman | Giulianna Farina | Tara Feeney |
        Elizabeth Rice
      </p>
    </footer>
</html>
