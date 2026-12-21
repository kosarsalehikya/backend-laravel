<?php

function getTasks() {

    if (file_exists(__DIR__ . "/../tasks.json")) {

        return json_decode(
            file_get_contents(__DIR__ . "/../tasks.json"),
            true
        ) ?? [];
    }
    return [];
}
function saveTasks($tasks) {

    file_put_contents(
        __DIR__ . "/../tasks.json",
        json_encode($tasks, JSON_PRETTY_PRINT)
    );

}