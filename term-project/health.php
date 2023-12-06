<?php
          require('config.php');
          session_start();
          $user = $_SESSION['username'];

          $sql = "SELECT `water` FROM `health` WHERE `user` = '" . $user . "';";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              // Output data of the first row
              $row = $result->fetch_assoc();
              $waterval = $row["water"];
          } 

          $sql = "SELECT `sleep` FROM `health` WHERE `user` = '" . $user . "';";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              // Output data of the first row
              $row = $result->fetch_assoc();
              $sleepval = $row["sleep"];
          } 

          $sql = "SELECT `study` FROM `health` WHERE `user` = '" . $user . "';";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              // Output data of the first row
              $row = $result->fetch_assoc();
              $studyval = $row["study"];
          } 

          $sql = "SELECT `exercise` FROM `health` WHERE `user` = '" . $user . "';";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              // Output data of the first row
              $row = $result->fetch_assoc();
              $exerciseval = $row["exercise"];
          } 

          $sql = "SELECT `fruit` FROM `health` WHERE `user` = '" . $user . "';";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              // Output data of the first row
              $row = $result->fetch_assoc();
              $fruitval = $row["fruit"];
          } 

          $sql = "SELECT `vegetables` FROM `health` WHERE `user` = '" . $user . "';";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              // Output data of the first row
              $row = $result->fetch_assoc();
              $vegval = $row["vegetables"];
          } 

          $sql = "SELECT `grain` FROM `health` WHERE `user` = '" . $user . "';";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              // Output data of the first row
              $row = $result->fetch_assoc();
              $grainval = $row["grain"];
          } 

          $sql = "SELECT `protein` FROM `health` WHERE `user` = '" . $user . "';";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              // Output data of the first row
              $row = $result->fetch_assoc();
              $proteinval = $row["protein"];
          } 

          $conn->close();
        ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Health | Stealth</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
      crossorigin="anonymous"
    ></script>
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="stylesheet" href="./assets/css/health.css" />
  </head>

  <body>
    <nav class="navbar">
    <div class="logo"><img src="./assets/images/Stealth.png" alt="Stealth Logo" width="150px"></div>
      <ul class="nav-links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="academics.php">Academics</a></li>
        <li><a href="health.php">Health</a></li>
        <li><a href="weekly.html">Calendar</a></li>
        <li id="logout"><a href="logout.php">Logout</a></li>
      </ul>
    </nav>

    <div class="header">
      <h1>An apple a day keeps the doctor away.</h1>
      <h2>Track your health here.</h2>
    </div>

    <div id="page-content">
      <fieldset id="trackers">
        <legend>Your Trackers</legend>

        <section class="tracker" id="water">
          <h5>Water</h5>
          <div class='count'>
              <button class="change-value" type="submit" name="tracker-type" onclick="updateValue('water', -1)">-</button>
            <h6><span id="counter-water"><?php echo $waterval; ?></span></h6>
            <button class="change-value" type="submit" name="change-value" onclick="updateValue('water', 1)">-</button>
          </div>
          <p id="water-goal">Goal: 8 cups</p>
        </section>

        <section class="tracker" id="sleep">
          <h5>Sleep</h5>
          <div class='count'>
              <button class="change-value" type="submit" name="tracker-type" onclick="updateValue('sleep', -1)">-</button>
            <h6><span id="counter-sleep"><?php echo $sleepval; ?></span></h6>
            <button class="change-value" type="submit" name="change-value" onclick="updateValue('sleep', 1)">-</button>
          </div>
          <p id="sleep-goal">Goal: 8 hours</p>
        </section>
<!-- 
        <section class="tracker" id="sleep">
          <h5>Sleep</h5>
          <div class='count'>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="sleep">
              <button class="change-value" type="submit" name="change_value" value="-1">-</button>
            <form>
            <h6><span id="counter-sleep"><?php echo $sleepval; ?></span></h6>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="sleep">
              <button class="change-value" type="submit" name="change_value" value="1">+</button>
            <form>
          </div>
          <p id="sleep-goal">Goal: 8 hours</p>
        </section> -->
<!--
        <section class="tracker" id="study"> 
          <h5>Study</h5>
          <div class='count'>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="study">
              <button class="change-value" type="submit" name="change_value" value="-1">-</button>
            <form>
            <h6><span id="counter-study"><?php echo $studyval; ?></span></h6>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="study">
              <button class="change-value" type="submit" name="change_value" value="1">+</button>
            <form>
          </div>
          <p id="study-goal">Goal: 2 hours</p>
        </section> -->

        <!--

        <section class="tracker" id="exercise">
          <h5>Exercise</h5>
          <div class='count'>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="exercise">
              <button class="change-value" type="submit" name="change_value" value="-1">-</button>
            <form>
            <h6><span id="counter-study"><?php echo $exerciseval; ?></span></h6>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="exercise">
              <button class="change-value" type="submit" name="change_value" value="1">+</button>
            <form>
          </div>
          <p id="exercise-goal">Goal: 1 hour</p>
        </section> -->

      </fieldset>

    <fieldset id="suggested-workout">
        <legend>Today's Workout</legend>
        <section id="muscle-groups">
            <h4 id="dayofWeek" class="muscle-group"></h4>
            <ul id="workout"></ul>
        <h5>Estimated time:</h5>
        <p>1 hour</p>
        <a id="see-schedule" href="./weekly.html"> Put on schedule </a>
      </fieldset>
      </section>

    <script>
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

            workouts = day.workout.split(', ').map(data => {
                workout = document.createElement('li');
                workout.classList.add("exercise");
                workout.textContent = data;
                return workout;
            });
            workouts.forEach(data => workoutList.appendChild(data));

        }

        function toggleWorkout() {
            const workoutList = document.getElementById('workout');
            workoutList.style.display = (workoutList.style.display === 'none') ? 'block' : 'none';
        }

        document.getElementById('dayofWeek').addEventListener('click', toggleWorkout);
        printWorkout();
    </script>


      <fieldset id="meals">
        <legend>Nutrition</legend>

        <!-- <section class="tracker" id="fruit">
          <h5>Fruit</h5>
          <div class='count'>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="fruit">
              <button class="change-value" type="submit" name="change_value" value="-1">-</button>
            <form>
            <h6><span id="counter-study"><?php echo $fruitval; ?></span></h6>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="fruit">
              <button class="change-value" type="submit" name="change_value" value="1">+</button>
            <form>
          </div>
          <p id="fruit-goal">Goal: 2 cups</p>
        </section>

        <section class="tracker" id="grain">
          <h5>Grain</h5>
          <div class='count'>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="grain">
              <button class="change-value" type="submit" name="change_value" value="-1">-</button>
            <form>
            <h6><span id="counter-study"><?php echo $grainval; ?></span></h6>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="grain">
              <button class="change-value" type="submit" name="change_value" value="1">+</button>
            <form>
          </div>
          <p id="grain-goal">Goal: 6 ounces</p>
        </section>

        <section class="tracker" id="vegetables">
          <h5>Vegetables</h5>
          <div class='count'>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="vegetables">
              <button class="change-value" type="submit" name="change_value" value="-1">-</button>
            <form>
            <h6><span id="counter-study"><?php echo $vegval; ?></span></h6>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="vegetables">
              <button class="change-value" type="submit" name="change_value" value="1">+</button>
            <form>
          </div>
          <p id="veg-goal">Goal: 2.5 cups</p>
        </section>

        <section class="tracker" id="protein">
          <h5>Protein</h5>
          <div class='count'>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="protein">
              <button class="change-value" type="submit" name="change_value" value="-1">-</button>
            <form>
            <h6><span id="counter-study"><?php echo $proteinval; ?></span></h6>
            <form method="POST" action="updatetracker.php">
              <input type="hidden" name="tracker_type" value="protein">
              <button class="change-value" type="submit" name="change_value" value="1">+</button>
            <form>
          </div>
          <p id="protein-goal">Goal: 6 ounces</p>
        </section> -->

      </fieldset>
    </div>

    <script src="./assets/scripts/health.js"></script>

    <footer>
      <p>
        Morgan Myers | Emily Goldman | Giulianna Farina | Tara Feeney |
        Elizabeth Rice
      </p>
    </footer>
  </body>
</html>


</body>
</html> 