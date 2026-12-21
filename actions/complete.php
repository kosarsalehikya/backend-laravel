<?php

require_once "../functions/tasks.php";

if (isset($_POST["id"])) {

    completeTask($_POST["id"]);

}

header("Location: ../index.php");
exit;