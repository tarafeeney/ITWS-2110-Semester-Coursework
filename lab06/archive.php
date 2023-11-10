<!-- file to  archive files and put them in a secondary (archived) table -->

<?php
// file where tables are defined + connection is made
require("db.php");

// gets json file
if(isset($_GET("json"))) {

    // opens file, reads it into contents
    $handle = fopen($_GET("json"), r);
    $contents = fread($handle, filesize($_GET("json")));
    fclose($handle);

    // turn into "readable" dataand split into array (first element)
    $data = json_decode($contents, true);
    $course = array_keys($data)[0];
    $crn = -1;

    // connect to database
    $conn = new mysqli($servername, $username, $password, $web_sys);

    // find titles
    $sql = "SELECT crn FROM web_sys WHERE title = '".$course."';";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $crn = $row["crn"];
        }
    }
    // sets type for each event
    foreach(array_keys($data[$course]) as $t) {
        $type = "lecture";
        if ($t == "Labs") {
            $type = "lab";
        }
        // prompt for another archival once successful
        foreach ($data[$course][$t] as $entry) {
            // insert into archive table
            $sql = "INSERT INTO web_sys_archive (crn,type, title,description,content) VALUES ('".$crn."', '".$type."','".$entry["Title"]."','".$entry["Description"]."','".$entry["Link to Slideshow"]."')";
            if($conn->query($sql)===TRUE){
                echo"<h1>Archive:</h1><hr><p>Success! <a href='./archive.php'>Archive another?</a><p>";
            }
        }
    }
} else {
    // allow user to select files to archive
    echo"<h1>Archive:</h1><hr><p>Select a file below to continue.<p>";
    $files = array_diff(scandir('.'), array('..', '.'));
    $files = array_filter($files, "endsWith");
    echo "<ul>";
    foreach ($files as $file) {
        echo "<li><a href='?json=".$file."</a></li>";
    }
    echo "</ul>";
}

// finds last element in the array
function endsWith($haystack, $needle=".json") {
    $length = strlen($needle);
    if(!$length) {
        return true;
    }
    return substr($haystack, -$length) === $needle;
}

?>