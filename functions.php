<?php

define("TASK_FILE", "tasks.txt");

function addTask($tasks, $task) {
    $tasks[] = $task;
    return $tasks;
}

function saveTasksToFile($tasks) {
    file_put_contents(TASK_FILE, implode(PHP_EOL, $tasks));
}

function readTasksFromFile() {
    if (!file_exists(TASK_FILE)) {
        return [];
    }

    $content = trim(file_get_contents(TASK_FILE));

    if ($content === "") {
        return [];
    }

    return explode(PHP_EOL, $content);
}

function getTasksFromUser($tasks = []) {
    $input = trim(fgets(STDIN));

    if (strtolower($input) === "done") {
        saveTasksToFile($tasks);
        return $tasks;
    }

    $tasks = addTask($tasks, $input);
    return getTasksFromUser($tasks);
}

function listTasks($tasks, $index = 0) {
    if (!isset($tasks[$index])) {
        return;
    }

    echo $index . ": " . $tasks[$index] . PHP_EOL;
    listTasks($tasks, $index + 1);
}

function updateTask($tasks, $index, $newTask) {
    if (isset($tasks[$index])) {
        $tasks[$index] = $newTask;
        saveTasksToFile($tasks);
    }
    return $tasks;
}

function deleteTask($tasks, $index) {
    if (isset($tasks[$index])) {
        unset($tasks[$index]);
        $tasks = array_values($tasks);
        saveTasksToFile($tasks);
    }
    return $tasks;
}
