<?php
  //php to start session for user after login
  session_start();

  if (!isset($_SESSION['username'])) {
      header("Location: index.php");
      exit();
  }
  $user = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Academics | Stealth</title>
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
    <link rel="stylesheet" href="./assets/css/academics.css" />
  </head>
  <body>
    <nav class="navbar">
      <div class="logo">
        <img
          src="/term-project/assets/Stealth.png"
          alt="Stealth Logo"
          width="150px"
        />
      </div>
      <ul class="nav-links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="academics.php">Academics</a></li>
        <li><a href="health.php">Health</a></li>
        <li><a href="weekly.html">Calendar</a></li>
        <li id="logout"><a href="logout.php">Logout</a></li>
      </ul>
    </nav>

    <div class="header">
      <h1>Never miss another deadline.</h1>
      <h2>Let's see what's coming up.</h2>
    </div>

    <div id="page-content">
      <fieldset id="assignments">
        <legend>Upcoming Assignments</legend>
        <form method="post" action="addassignment.php">
          <div class="row">
            <div class="col-8">
              <input
                type="text"
                class="form-control input"
                placeholder="Enter assignment"
                name="assignment-name"
                required
              />
            </div>
            <div class="col-4">
              <input
                type="date"
                class="form-control input"
                name="assignment-date"
                required
              />
            </div>
          </div>
          <input type="submit" value="Add Assignment" class="add-btn" />
        </form>

        <?php
          require('config.php');
          $sql = "SELECT * FROM `academics` WHERE user = '" . $user . "';";
          $result = $conn->query($sql);
          
          // Check if there are rows returned
          if ($result->num_rows > 0) {
              // Output data of each row
              while($row = $result->fetch_assoc()) {
                echo '<div class="row assignment">
                <div class="col-sm-8"> <p>' . $row["assignmentName"] . '</p></div>
                <div class="col-sm-4 done">
                  <p>' . $row["assignmentDate"] . '</p>
                </div>
              </div>';
              }
          } else {
              echo "No assignments!";
          }
          // Close the database connection
          $conn->close();
        ?>
      </fieldset>

      <fieldset id="classes">
        <legend>Classes</legend>
        <div class="colClass1">
          <h6>Intro to Biology</h6>
          <p>M/Th 2:00-3:50</p>
        </div>
        <div class="colClass2">
          <h6>Comp Organization</h6>
          <p>T/F 8:00-9:50</p>
        </div>
        <div class="colClass3">
          <h6>Foundations of CS</h6>
          <p>T/F 10:00-11:50</p>
        </div>
        <div class="colClass4">
          <h6>Web Sys Development</h6>
          <p>T/F 2:00-3:50</p>
        </div>
      </fieldset>

      <fieldset id="study">
        <legend>Study Times</legend>
        <div class="col class">
          <h5>Comp Org Test #1</h5>
          <p>Suggested time: 4 hrs</p>
          <p class="best">Best times:</p>
          <ul>
            <li>Thurs: 5-7pm</li>
            <li>Fri: 8-10pm</li>
            <li>Sat: 12-2pm</li>
          </ul>
        </div>
        <div class="col class">
          <h5>FOCS HW #3</h5>
          <p>Suggested time: 2 hrs</p>
          <p class="best">Best times:</p>
          <ul>
            <li>Mon: 12-2pm</li>
            <li>Tues: 12-1pm</li>
            <li>Wed: 10-11am</li>
          </ul>
        </div>
      </fieldset>
    </div>

    <div>
      <fieldset id="widget">
        <legend>Study Music Suggestions</legend>
        <div class="widgets-container">
          <div class="widget1">
            <iframe
              style="border-radius: 12px"
              src="https://open.spotify.com/embed/playlist/37i9dQZF1DX8NTLI2TtZa6?utm_source=generator"
              width="250%"
              height="400"
              frameborder="0"
              allowfullscreen=""
              allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
              loading="lazy"
            ></iframe>
          </div>
          <div class="widget2">
            <iframe
              style="border-radius: 12px"
              src="https://open.spotify.com/embed/playlist/37i9dQZF1DX2XFkp2ZtYHj?utm_source=generator"
              width="250%"
              height="400"
              frameborder="0"
              allowfullscreen=""
              allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
              loading="lazy"
            ></iframe>
          </div>
        </div>
      </fieldset>
    </div>

    <footer>
      <p>
        Morgan Myers | Emily Goldman | Giulianna Farina | Tara Feeney |
        Elizabeth Rice
      </p>
    </footer>

    <script src="./assets/scripts/academic.js"></script>
  </body>
</html>
