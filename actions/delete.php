<?php

require_once "../functions/tasks.php";

if (isset($_POST["id"])) {

    deleteTask($_POST["id"]);

}

header("Location: ../index.php");
exit;