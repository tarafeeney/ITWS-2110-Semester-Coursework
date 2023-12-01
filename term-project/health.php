<?php
$servername = "localhost";
$username = "root";
$password = "";  
$dbname = "health";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$checkIfExistsQuery = "SHOW COLUMNS FROM health LIKE 'name'";
$result = $conn->query($checkIfExistsQuery);

if ($result->num_rows == 0) {
    $addColumnQuery = "ALTER TABLE health ADD COLUMN name VARCHAR(255)";
    $conn->query($addColumnQuery);
}

$names = ['water', 'sleep', 'study', 'fruit', 'grain', 'vegetable','protein'];

$waterValue = 0;  
$sleepValue = 0;  
$studyValue = 0;  
$fruitValue = 0;  
$grainValue = 0;  
$vegValue = 0;  
$proteinValue=0;

foreach ($names as $name) {
    $updateQuery = "UPDATE health SET $name = 0 WHERE name = '$name'";
}

$conn->close();
?>


<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>

<body>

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


  <script>
        function increase(item, add) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "update.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            var parameter = "item=" + item + "&add=" + add;
            xhr.send(parameter);

            var counter = document.getElementById("counter-" + item);
            counter.innerHTML = parseInt(counterElement.innerHTML) + add;
        }

        function decrease(item, minus) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "update.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            var params = "item=" + item + "&minus=" + minus;
            xhr.send(params);

            var counter = document.getElementById("counter-" + item);
            counter.innerHTML = parseInt(counter.innerHTML) - minus;
        }

    </script>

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
          <button class="change-value" onclick="decrease('water', 1)">-</button>
            <h6><span id="counter-water"><?php echo $waterValue; ?></span></h6>
            <button class="change-value" onclick="increase('water', 1)">+</button>      
          </div>
          <p id="water-goal">Goal: 8 cups</p>
        </section>

        <section class="tracker" id="sleep">
          <h5>Sleep</h5>
          <div class="count">
          <button class="change-value" onclick="decrease('sleep', 1)">-</button>
            <h6><span id="counter-sleep"><?php echo $sleepValue; ?></span></h6>
            <button class="change-value" onclick="increase('sleep', 1)">+</button>      
          </div>
          <p id="sleep-goal">Goal: 8 hours</p>
        </section>
        <section class="tracker" id="study">
          <h5>Study</h5>
          <div class="count">
            <button class="change-value" onclick="decrease('study', 1)">-</button>
            <h6><span id="counter-study"><?php echo $studyValue; ?></span></h6>
            <button class="change-value" onclick="increase('study', 1)">+</button>      
          </div>
          <p id="study-goal">Goal: 3 hours</p>
        </section>
        <section class="tracker" id="protein">
          <h5>Add another!</h5>
          <button id="new-tracker">+</button>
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

        <section class="tracker" id="fruits">
          <h5>Fruits</h5>
          <div class="count">
          <button class="change-value" onclick="decrease('fruit', 1)">-</button>
            <h6><span id="counter-fruit"><?php echo $fruitValue; ?></span></h6>
            <button class="change-value" onclick="increase('fruit', 1)">+</button>      
          </div>
          <p id="fruit-goal">Goal: 2 cups</p>
        </section>
        <section class="tracker" id="grains">
          <h5>Grains</h5>
          <div class="count">
            <button class="change-value" onclick="decrease('grain', 1)">-</button>
            <h6><span id="counter-grain"><?php echo $grainValue; ?></span></h6>
            <button class="change-value" onclick="increase('grain', 1)">+</button>    
          </div>
          <p id="grain-goal">Goal: 6 ounces</p>
        </section>
        <section class="tracker" id="vegetables">
          <h5>Vegetables</h5>
          <div class="count">
          <button class="change-value" onclick="decrease('vegetable', 1)">-</button>
            <h6><span id="counter-vegetable"><?php echo $vegValue; ?></span></h6>
            <button class="change-value" onclick="increase('vegetable', 1)">+</button>    
          </div>
          <p id="veggie-goal">Goal: 2.5 cups</p>
        </section>
        <section class="tracker" id="protein">
          <h5>Protein</h5>
          <div class="count">
          <button class="change-value" onclick="decrease('protein', 1)">-</button>
            <h6><span id="counter-protein"><?php echo $proteinValue; ?></span></h6>
            <button class="change-value" onclick="increase('protein', 1)">+</button>    
          </div>
          <p id="protein-goal">Goal: 5.5 ounces</p>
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