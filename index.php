<?php

require_once "functions/tasks.php";

$tasks = getTasks();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Todo List</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <h1>My Todo List</h1>

    <form action="actions/add.php" method="POST">

        <input
            type="text"
            name="task"
            placeholder="Write a task..."
        >

        <button type="submit">
            Add Task
        </button>

    </form>

    <hr>

    <?php foreach ($tasks as $task): ?>

        <div>

            <span>
                <?= htmlspecialchars($task["title"]) ?>
            </span>

            <form action="actions/complete.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($task["id"]) ?>"
                >

                <button type="submit">
                    <?= $task["done"] ? "Undo" : "Complete" ?>
                </button>

            </form>

            <form action="actions/delete.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($task["id"]) ?>"
                >

                <button type="submit">
                    Delete
                </button>

            </form>

        </div>

    <?php endforeach; ?>

</body>

</html>