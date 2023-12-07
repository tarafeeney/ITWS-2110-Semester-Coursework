<?php
require("config.php");
  //php to start session for user after login
  session_start();

  if (!isset($_SESSION['username'])) {
      header("Location: index.php");
      exit();
  }
  $user = $_SESSION['username'];

  $sql = "SELECT `water` FROM `health` WHERE `user` = '" . $user . "';";
  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $waterval = $row["water"];
 } 

  $sql = "SELECT `sleep` FROM `health` WHERE `user` = '" . $user . "';";
  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $sleepval = $row["sleep"];
} 

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard | Stealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="stylesheet" href="./assets/css/dashboard.css" />
  </head>
  <body>
    <nav class="navbar">
    <div class="logo"><img src="./assets/images/Stealth.png" alt="Stealth Logo" width="150px"></div>
      <ul class="nav-links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="academics.php">Academics</a></li>
        <li><a href="health.php">Health</a></li>
        <li><a href="weekly.php">Calendar</a></li>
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
          $user = $_SESSION['username'];

          $sql = "SELECT * FROM `academics` WHERE user = '" . $user . "';";
          $result = $conn->query($sql);
          
          // Check if there are rows returned
          if ($result->num_rows > 0) {
            $counter = 0;
              while($row = $result->fetch_assoc() and $counter < 3) {
                echo '<section class="assignment">
                <h5>' . $row["assignmentName"] . '</h5>
                <h6>Due: ' . substr($row["assignmentDate"], 5) . '</h6>
              </section>';
              $counter++;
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
            <h4 id="dayofWeek" class="muscle-group"></h4>
        <h5>Estimated time:</h5>
        <p>1 hour</p>
        <a id="see-schedule" href="./weekly.html"> See on schedule </a>
      </fieldset>

    <!-- <script>
        function printWorkout() {
            const schedule = [
                {day: 'Monday', exercise: 'Push Day', workout: 'Bench Press (3 sets of 10), Overhead Press (3 sets of 10), Tricep Extensions (3 sets of 10)'},
                {day: 'Tuesday', exercise: 'Pull Day', workout: '(Assisted or Unassisted) Pull-ups (3 sets of 10), Rows (3 sets of 10), Bicep Curls (3 sets of 10)'},
                {day: 'Friday', exercise: 'Pull Day', workout: '(Assisted or Unassisted) Pull-ups (3 sets of 10), Rows (3 sets of 10), Bicep Curls (3 sets of 10)'},
                {day: 'Wednesday', exercise: 'Leg Day', workout: 'Squats (3 sets of 10), Calf Raises (2 sets of 20), Romanian Dead Lifts (3 sets of 10)'},
                {day: 'Saturday', exercise: 'Legs Day', workout: 'Squats (3 sets of 10), Calf Raises (2 sets of 20), Romanian Dead Lifts (3 sets of 10)'},
                {day: 'Sunday', exercise: 'Rest Day',workout: 'No workouts today!'}
            ];

            const today = new Date().toLocaleString('en-US', {weekday: 'long'});
            const dayofWeek = document.getElementById('dayofWeek');
            const workoutList = document.getElementById('workout');

            const day = schedule.find((thisDay) => thisDay.day === today);

            dayofWeek.textContent = `${day.exercise}`;

        }

        function toggleWorkout() {
            const workoutList = document.getElementById('workout');
            workoutList.style.display = (workoutList.style.display === 'none') ? 'block' : 'none';
        }

        document.getElementById('dayofWeek').addEventListener('click', toggleWorkout);
        printWorkout();
    </script> -->

          <fieldset id="trackers">
            <legend>Your Trackers</legend>

            <section class="tracker" id="water">
            <h5>Water</h5>
            <div class="count">
            <button class="change-value" type="submit" name="tracker-type" onclick="updateDashValue('water', -1)">-</button>
            <h6><span id="dash-counter-water"><?php echo $waterval; ?></span></h6>
            <button class="change-value" type="submit" name="change-value" onclick="updateDashValue('water', 1)">+</button>
            </div>
            <p id="water-goal">Goal: 8 cups</p>
          </section>

          <section class="tracker" id="sleep">
            <h5>Sleep</h5>
            <div class="count">
            <button class="change-value" type="submit" name="tracker-type" onclick="updateDashValue('sleep', -1)">-</button>
            <h6><span id="dash-counter-sleep"><?php echo $sleepval; ?></span></h6>
            <button class="change-value" type="submit" name="change-value" onclick="updateDashValue('sleep', 1)">+</button>
            </div>
            <p id="sleep-goal">Goal: 8 hours</p>
          </section>

          <button id="add-tracker" onclick="location.href = 'health.php';">See More</button>
          </fieldset>

          <script>
            function updatePHP(trackerType, val) {
              // Data to be sent as JSON
              var xmlhttp = new XMLHttpRequest();
              xmlhttp.open(
                "GET",
                "updatetracker.php?tracker_type=" + trackerType + "&change_value=" + val,
                true
              );
              xmlhttp.send();
            }

            function updateDashValue(type, val) {
              var tracker = document.getElementById("dash-counter-" + type);
              var current = tracker.innerHTML;
              var newval = parseInt(current) + val;
              tracker.innerHTML = newval;

              updatePHP(type, newval);
            }

          </script>
          
          </div>
        </div>
      </div>

    <footer>
      <p>
        Morgan Myers | Emily Goldman | Giulianna Farina | Tara Feeney |
        Elizabeth Rice
      </p>
    </footer>

    <script src="./assets/scripts/dashboard.js"></script>
  </body>
</html>
