<?php
require "functions.php";

echo "Enter tasks (type 'done' to finish):\n";

$tasks = getTasksFromUser();

echo "\nTasks from file:\n";
$tasks = readTasksFromFile();
listTasks($tasks);

$tasks = updateTask($tasks, 0, "Updated task");

$tasks = deleteTask($tasks, 1);

echo "\nAfter update and delete:\n";
$tasks = readTasksFromFile();
listTasks($tasks);
