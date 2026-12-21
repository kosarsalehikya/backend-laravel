<?php

require_once __DIR__ . "/../config/database.php";

function addTask($title) {

    $tasks = getTasks();

    $tasks[] = [
        "id" => uniqid(),
        "title" => $title,
        "done" => false
    ];

    saveTasks($tasks);

}

function deleteTask($id) {

    $tasks = getTasks();

    foreach ($tasks as $key => $task) {

        if ($task["id"] == $id) {
            unset($tasks[$key]);
        }

    }

    $tasks = array_values($tasks);

    saveTasks($tasks);

}

function completeTask($id) {

    $tasks = getTasks();

    foreach ($tasks as $key => $task) {

        if ($task["id"] == $id) {

            $tasks[$key]["done"] = !$task["done"];

        }

    }

    saveTasks($tasks);

}