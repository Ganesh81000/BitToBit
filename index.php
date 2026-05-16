<?php
$file = "tasks.txt";

// Add task
if(isset($_POST['add'])){
    $task = $_POST['task'];

    if(!empty($task)){
        file_put_contents($file, $task . PHP_EOL, FILE_APPEND);
    }
}

// Delete task
if(isset($_GET['delete'])){
    $deleteTask = $_GET['delete'];

    $tasks = file($file, FILE_IGNORE_NEW_LINES);

    unset($tasks[$deleteTask]);

    file_put_contents($file, implode(PHP_EOL, $tasks));
}

// Read tasks
$tasks = file($file, FILE_IGNORE_NEW_LINES);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple To-Do App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>My To-Do List</h2>

<form method="POST">
    <input type="text" name="task" placeholder="Enter task">
    <button type="submit" name="add">Add Task</button>
</form>

<ul>
    <?php foreach($tasks as $index => $task){ ?>
        <li>
            <?php echo $task; ?>
            <a href="?delete=<?php echo $index; ?>">Delete</a>
        </li>
    <?php } ?>
</ul>

</body>
</html>