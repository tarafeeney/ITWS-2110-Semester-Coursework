<?php
  $waterval = 0;
  $sleepval = 0;
  $studyval = 0;
  $exerciseval = 0;
  $grainval = 0;
  $fruitval = 0;
  $vegval = 0;
  $proteinval = 0;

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
      <div class="logo">Stealth</div>
      <ul class="nav-links">
        <li><a href="dashboard.html">Home</a></li>
        <li><a href="academics.html">Academics</a></li>
        <li><a href="health.html">Health</a></li>
        <li><a href="weekly.html">Calendar</a></li>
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
          <div class="count">
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="water">
            <button class="change-value" type="submit" name="change_value" value="-">-</button>
          </form>
          <h6><span id="counter-water"><?php echo $waterval; ?></span></h6>
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="water">
            <button class="change-value" type="submit" name="change_value" value="+">+</button>
          </form>     
          </div>
          <p id="water-goal">Goal: 8 cups</p>
        </section>

        <section class="tracker" id="sleep">
          <h5>Sleep</h5>
          <div class="count">
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="sleep">
            <button class="change-value" type="submit" name="change_value" value="-">-</button>
          </form>
          <h6><span id="counter-sleep"><?php echo $sleepval; ?></span></h6>
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="sleep">
            <button class="change-value" type="submit" name="change_value" value="+">+</button>
          </form>     
          </div>
          <p id="sleep-goal">Goal: 8 hours</p>
        </section>

        <section class="tracker" id="study">
          <h5>Study</h5>
          <div class="count">
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="study">
            <button class="change-value" type="submit" name="change_value" value="-">-</button>
          </form>
          <h6><span id="counter-study"><?php echo $studyval; ?></span></h6>
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="study">
            <button class="change-value" type="submit" name="change_value" value="+">+</button>
          </form>     
          </div>
          <p id="study-goal">Goal: 2 hours</p>
        </section>

        <section class="tracker" id="exercise">
          <h5>Exercise</h5>
          <div class="count">
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="exercise">
            <button class="change-value" type="submit" name="change_value" value="-">-</button>
          </form>
          <h6><span id="counter-exercise"><?php echo $exerciseval; ?></span></h6>
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="exercise">
            <button class="change-value" type="submit" name="change_value" value="+">+</button>
          </form>     
          </div>
          <p id="exercise-goal">Goal: 1 hours</p>
        </section>

      </fieldset>

      <fieldset id="suggested-workout">
        <legend>Today's Workout</legend>
        <h4>Push Day</h4>
        <section id="muscle-groups">
          <div class="muscle">
            <h4 id="muscle-group1">Chest</h4>
            <div id="exercise-info1" class="exercises">
              <ol>
                <li>3 x 8 bench press</li>
                <li>2 x 8 incline bench</li>
                <li>3 x 10 chest fly</li>
              </ol>
            </div>
          </div>
          <div class="muscle">
            <h4 id="muscle-group2">Shoulders</h4>
            <div id="exercise-info2" class="exercises">
              <ol>
                <li>3 x 8 shoulder press</li>
                <li>2 x 10 lateral raises</li>
                <li>3 x 8 rear delt fly</li>
              </ol>
            </div>
          </div>
        </section>
        <h5>Estimated time:</h5>
        <p>45 minutes, 4:00-4:45pm</p>
        <a id="see-schedule" href="./weekly.html"> See on schedule </a>
      </fieldset>

      <fieldset id="meals">
        <legend>Nutrition</legend>

        <section class="tracker" id="fruit">
          <h5>Fruit</h5>
          <div class="count">
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="fruit">
            <button class="change-value" type="submit" name="change_value" value="-">-</button>
          </form>
          <h6><span id="counter-fruit"><?php echo $fruitval; ?></span></h6>
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="fruit">
            <button class="change-value" type="submit" name="change_value" value="+">+</button>
          </form>     
          </div>
          <p id="fruit-goal">Goal: 2 cups</p>
        </section>

        <section class="tracker" id="grain">
          <h5>Grain</h5>
          <div class="count">
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="grain">
            <button class="change-value" type="submit" name="change_value" value="-">-</button>
          </form>
          <h6><span id="counter-grain"><?php echo $grainval; ?></span></h6>
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="grain">
            <button class="change-value" type="submit" name="change_value" value="+">+</button>
          </form>     
          </div>
          <p id="grain-goal">Goal: 6 ounces</p>
        </section>

        <section class="tracker" id="vegetables">
          <h5>Vegetables</h5>
          <div class="count">
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="vegetables">
            <button class="change-value" type="submit" name="change_value" value="-">-</button>
          </form>
          <h6><span id="counter-vegetables"><?php echo $vegval; ?></span></h6>
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="vegetables">
            <button class="change-value" type="submit" name="change_value" value="+">+</button>
          </form>     
          </div>
          <p id="vegetables-goal">Goal: 2.5 cups</p>
        </section>

        <section class="tracker" id="protein">
          <h5>Protein</h5>
          <div class="count">
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="protein">
            <button class="change-value" type="submit" name="change_value" value="-">-</button>
          </form>
          <h6><span id="counter-protein"><?php echo $proteinval; ?></span></h6>
          <form action="update_tracker.php" method="post">
            <input type="hidden" name="tracker_type" value="protein">
            <button class="change-value" type="submit" name="change_value" value="+">+</button>
          </form>     
          </div>
          <p id="protein-goal">Goal: 6 ounces</p>
        </section>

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