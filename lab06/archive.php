<!-- file to  -->

<?php

require("db.php");

if(isset($_GET("json"))) {
    $handle = fopen($_GET("json"), r);
    $contents = fread($handle, filesize($_GET("json")));
    fclose($handle);
    $data = json_decode($contents, true);
    $course = array_keys($data)[0];
    $crn = -1;
    $conn = new mysqli($db_server, $db_user, $db_password, $db_db);
    $sql = "SELECT crn FROM courses WHERE title = '".$course."';";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $crn = $row["crn"];
        }
    }
    foreach(array_keys($data[$course]) as $t) {
        $type = "lecture";
        if ($t == "Labs") {
            $type = "lab";
        }
        foreach ($data[$course][$t] as $entry) {
            $sql = "INSERT INTO course_archive (crn,type, title,description,content) VALUES ('".$crn."', '".$type."','".$entry["Title"]."','".$entry["Description"]."','".$entry["Link to Slideshow"]."')";
            if($conn->query($sql)===TRUE){
                echo"<h1>LMS Archival Tool</h1><hr><p>Success! <a href='./archive.php'>Archive another?</a><p>";
            }
        }
    }
} else {
    echo"<h1>LMS Archival Tool</h1><hr><p>Select a file below to continue.<p>";
    $files = array_diff(scandir('.'), array('..', '.'));
    $files = array_filter($files, "endsWith");
    echo "<ul>";
    foreach ($files as $file) {
        echo "<li><a href='?json=".$file."</a></li>";
    }
    echo "</ul>";
}

function endsWith($haystack, $needle=".json") {
    $length = strlen($needle);
    if(!$length) {
        return true;
    }
    return substr($haystack, -$length) === $needle;
}

?>