<?php 
  require("config.php");
  session_start();
  $user = $_SESSION['username'];

  $sql = "SELECT `events` FROM `calendar` WHERE `user` = 'test';";
  $result = $conn->query($sql);
  if($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // echo $row;
    $previous = $row['events'];
    echo $row['events'];
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Weekly Schedule | Stealth</title>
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
    <script
      src="https://code.jquery.com/jquery-3.7.1.min.js"
      integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
      crossorigin="anonymous"
    ></script>
    <script src="./assets/scripts/weekly.js"></script>
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="stylesheet" href="./assets/css/weekly.css" />
  </head>
  <body>
    <nav class="navbar">
      <div class="logo">
        <img
          src="./assets/images/Stealth.png"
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
      <h1>Scheduling has never been so easy.</h1>
      <h2>Add your commitments here, we'll do the rest.</h2>
    </div>

    <div class="container text-center" id="weekly-schedule">
      <div class="row" id="head">
        <div class="col">Time</div>
        <div class="col">Monday</div>
        <div class="col">Tuesday</div>
        <div class="col">Wednesday</div>
        <div class="col">Thursday</div>
        <div class="col">Friday</div>
        <div class="col">Saturday</div>
        <div class="col">Sunday</div>
      </div>
      <div class="row" id="am6">
        <div class="col time">6:00am</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="am7">
        <div class="col time">7:00am</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="am8">
        <div class="col time">8:00am</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="am9">
        <div class="col time">9:00am</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="am10">
        <div class="col time">10:00am</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="am11">
        <div class="col time">11:00am</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm12">
        <div class="col time">12:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm1">
        <div class="col time">1:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm2">
        <div class="col time">2:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm3">
        <div class="col time">3:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm4">
        <div class="col time">4:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm5">
        <div class="col time">5:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm6">
        <div class="col time">6:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm7">
        <div class="col time">7:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm8">
        <div class="col time">8:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm9">
        <div class="col time">9:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm10">
        <div class="col time">10:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="pm11">
        <div class="col time">11:00pm</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
      <div class="row" id="am12">
        <div class="col time">12:00am</div>
        <div
          class="col mon day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col tue day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col wed day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col thu day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col fri day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sat day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
        <div
          class="col sun day"
          data-bs-toggle="modal"
          data-bs-target="#addTime"
        ></div>
      </div>
    </div>
    <div
      class="modal fade"
      id="addTime"
      tabindex="-1"
      aria-labelledby="addTimeLable"
      aria-hidden="true"
    >
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="addTimeLable">Add Commitment</h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div class="input-group mb-3">
              <input
                type="text"
                class="form-control"
                id="name"
                placeholder="Name"
                aria-label="Name"
              />
            </div>
            <div class="dropdown inline-button">
              <button
                class="btn btn-secondary dropdown-toggle"
                id="day"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Day
              </button>
              <ul class="dropdown-menu scrollable">
                <li><a class="dropdown-item day-item" href="#">Monday</a></li>
                <li><a class="dropdown-item day-item" href="#">Tuesday</a></li>
                <li>
                  <a class="dropdown-item day-item" href="#">Wednesday</a>
                </li>
                <li><a class="dropdown-item day-item" href="#">Thursday</a></li>
                <li><a class="dropdown-item day-item" href="#">Friday</a></li>
                <li><a class="dropdown-item day-item" href="#">Saturday</a></li>
                <li><a class="dropdown-item day-item" href="#">Sunday</a></li>
              </ul>
            </div>
            <div class="dropdown inline-button">
              <button
                class="btn btn-secondary dropdown-toggle time-select"
                id="start-time"
                name="start-time"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Start Time
              </button>
              <ul class="dropdown-menu scrollable">
                <li><a class="dropdown-item start-item" href="#">6:00am</a></li>
                <li><a class="dropdown-item start-item" href="#">7:00am</a></li>
                <li><a class="dropdown-item start-item" href="#">8:00am</a></li>
                <li><a class="dropdown-item start-item" href="#">9:00am</a></li>
                <li>
                  <a class="dropdown-item start-item" href="#">10:00am</a>
                </li>
                <li>
                  <a class="dropdown-item start-item" href="#">11:00am</a>
                </li>
                <li>
                  <a class="dropdown-item start-item" href="#">12:00pm</a>
                </li>
                <li><a class="dropdown-item start-item" href="#">1:00pm</a></li>
                <li><a class="dropdown-item start-item" href="#">2:00pm</a></li>
                <li><a class="dropdown-item start-item" href="#">3:00pm</a></li>
                <li><a class="dropdown-item start-item" href="#">4:00pm</a></li>
                <li><a class="dropdown-item start-item" href="#">5:00pm</a></li>
                <li><a class="dropdown-item start-item" href="#">6:00pm</a></li>
                <li><a class="dropdown-item start-item" href="#">7:00pm</a></li>
                <li><a class="dropdown-item start-item" href="#">8:00pm</a></li>
                <li><a class="dropdown-item start-item" href="#">9:00pm</a></li>
                <li>
                  <a class="dropdown-item start-item" href="#">10:00pm</a>
                </li>
                <li>
                  <a class="dropdown-item start-item" href="#">11:00pm</a>
                </li>
                <li>
                  <a class="dropdown-item start-item" href="#">12:00am</a>
                </li>
              </ul>
            </div>
            <div class="dropdown inline-button">
              <button
                class="btn btn-secondary dropdown-toggle time-select"
                id="end-time"
                name="end-time"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                End Time
              </button>
              <ul class="dropdown-menu scrollable">
                <li><a class="dropdown-item end-item" href="#">6:00am</a></li>
                <li><a class="dropdown-item end-item" href="#">7:00am</a></li>
                <li><a class="dropdown-item end-item" href="#">8:00am</a></li>
                <li><a class="dropdown-item end-item" href="#">9:00am</a></li>
                <li><a class="dropdown-item end-item" href="#">10:00am</a></li>
                <li><a class="dropdown-item end-item" href="#">11:00am</a></li>
                <li><a class="dropdown-item end-item" href="#">12:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">1:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">2:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">3:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">4:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">5:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">6:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">7:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">8:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">9:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">10:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">11:00pm</a></li>
                <li><a class="dropdown-item end-item" href="#">12:00am</a></li>
              </ul>
            </div>
            <div class="form-check">
              <input
                class="form-check-input"
                type="checkbox"
                value=""
                id="flexible"
              />
              <label class="form-check-label" for="flexible">
                Flexible Commitment?
              </label>
            </div>
            <div class="dropdown">
              <button
                class="btn btn-secondary dropdown-toggle"
                id="special-marker"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Special Category
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item special-item" href="#">Class</a>
                </li>
                <li>
                  <a class="dropdown-item special-item" href="#">Exercise</a>
                </li>
                <li>
                  <a class="dropdown-item special-item" href="#"
                    >Extracurricular</a
                  >
                </li>
                <li>
                  <a class="dropdown-item special-item" href="#">Studying</a>
                </li>
                <li>
                  <a class="dropdown-item special-item" href="#">Eat</a>
                </li>
                <li>
                  <a class="dropdown-item special-item" href="#">Sleep</a>
                </li>
              </ul>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Close
            </button>
            <button
              type="button"
              class="btn btn-primary"
              id="save"
              data-bs-dismiss="modal"
              onclick="convertToJson('<?php $previous; ?>')"
            >
              Save changes
            </button>
            <button
              type="button"
              class="btn btn-primary"
              id="clear"
              data-bs-dismiss="modal"
            >
              Clear Schedule
            </button>
          </div>
        </div>
      </div>
    </div>

    <footer>
      <p>
        Morgan Myers | Emily Goldman | Giulianna Farina | Tara Feeney |
        Elizabeth Rice
      </p>
    </footer>

    <script src="./assets/scripts/weekly2.js"></script>
  </body>
</html>
