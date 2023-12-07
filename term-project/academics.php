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
          <button id="add-assignment" type="submit">Add Assignment</button>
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
                <div class="col-sm-8 assignmentName"> <h6>' . $row["assignmentName"] . '</h6></div>
                <div class="col-sm-4 assignmentDate">
                  <p>' . substr($row["assignmentDate"], 5) . '</p>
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

      <!-- PULL FROM CALENDAR TABLE -->
      <fieldset id="classes">
        <legend>Links to Resources</legend>
        <div class="colClass1 class">
          <h6><a href="https://info.rpi.edu/advising-learning-assistance" style="color:white">ALAC Resource</a></h6>
        </div>
        <div class="colClass2 class">
          <h6><a href="https://info.rpi.edu/advising-learning-assistance/learning-assistance/#TutoringServices" style="color:white">Tutoring Resource</a></h6>
        </div>
        <div class="colClass3 class">
          <h6><a href="https://info.rpi.edu/advising-learning-assistance/advising" style="color:white">Advising</a></h6>
        </div>
        <div class="colClass4 class">
          <h6><a href ="https://quacs.org/spring2024/#/" style="color:white">Schedule Help</a></h6>
        </div>
        <div class="colClass4 class">
          <h6><a href ="https://success.studentlife.rpi.edu/current-students/academic-and-personal-support/resources-students" style="color:white">Overall Student Help</a></h6>
        </div>
      </fieldset>

      <fieldset id="study">
        <legend>Clock</legend>
        <div class="col class">
          <iframe class="clock" src="https://free.timeanddate.com/clock/i952nvgk/n12/szw310/szh310/hoc292929/hbw3/hfce57124/cf100/hgr0/fas14/fac292929/fdi70/mqcfff/mql10/mqw2/mqd96/mhcfff/mhl15/mhw2/mhd96/mmcfff/mml8/hhcbbb/hmcddd/hsceee" frameborder="0" width="100%" height="310px"></iframe>
        </div>
      </fieldset>

      </div>

      <!-- <fieldset id="widget1"> 
        <legend>Study Music Suggestions</legend>
        <div class="widgets-container">
            <div class="widget1">
                <iframe style="border-radius: 12px;" src="https://open.spotify.com/embed/playlist/37i9dQZF1DX8NTLI2TtZa6?utm_source=generator" width="100%" height="400" frameborder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
            </div>
        </div> -->
        
      </fieldset>
      <fieldset id="widget2"> 
        <legend>Study Music Suggestions</legend>
        <div class="widgets-container">
            <div class="widget2">
                <iframe style="border-radius: 12px;" src="https://open.spotify.com/embed/playlist/37i9dQZF1DX2XFkp2ZtYHj?utm_source=generator" width="100%" height="400" frameborder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>        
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