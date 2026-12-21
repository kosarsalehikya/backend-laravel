<?php

require_once "../functions/tasks.php";

if (isset($_POST["task"])) {

    $task = trim($_POST["task"]);

    if ($task != "") {
        addTask($task);
    }

}

header("Location: ../index.php");
exit;