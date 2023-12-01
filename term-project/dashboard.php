<?php
  //php to start session for user after login
  session_start();

  if (!isset($_SESSION['username'])) {
      header("Location: index.php");
      exit();
  }
  $username = $_SESSION['username'];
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
      <div class="logo"><img src="/term-project/assets/Stealth.png" alt="Stealth Logo" width="150px"></div>
      <ul class="nav-links">
        <li><a href="dashboard.html">Home</a></li>
        <li><a href="academics.html">Academics</a></li>
        <li><a href="health.html">Health</a></li>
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
          <section class="assignment">
            <h5>Web Sys Midterm</h5>
            <h6>Due: 10/17</h6>
            <input type="checkbox" class="finished" />
            <label>Done?</label>
          </section>

          <section class="assignment">
            <h5>FOCS HW #3</h5>
            <h6>Due: 10/19</h6>
            <input type="checkbox" class="finished" />
            <label>Done?</label>
          </section>

          <section class="assignment">
            <h5>Web Sys Quiz #1</h5>
            <h6>Due: 10/20</h6>
            <input type="checkbox" class="finished" />
            <label>Done?</label>
          </section>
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
            <button class="change-value" id="decrease-value-water">-</button>
            <h6><span id="counter-water">0</span></h6>
            <button class="change-value" id="increase-value-water">+</button>
          </div>
          <p id="water-goal">Goal: 8 cups</p>
        </section>

        <section class="tracker" id="sleep">
          <h5>Sleep</h5>
          <div class="count">
            <button class="change-value" id="decrease-value-sleep">-</button>
            <h6><span id="counter-sleep">0</span></h6>
            <button class="change-value" id="increase-value-sleep">+</button>
          </div>
          <p id="sleep-goal">Goal: 8 hours</p>
        </section>
        <button id="add-tracker" onClick="">+</button>
    </div>

    <script src="./assets/scripts/dashboard.js"></script>
    <footer>
      <p>
        Morgan Myers | Emily Goldman | Giulianna Farina | Tara Feeney |
        Elizabeth Rice
      </p>
    </footer>
  </body>
</html>
