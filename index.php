
<?php

require_once 'classes/DatabaseFactory.php';
require_once 'classes/Task.php';

$tasks = [];

try {
    $database = DatabaseFactory::create();
    $task = new Task($database->getConnection());

    if (isset($_POST['title']) && trim($_POST['title']) !== '') {
        $task->addTask(trim($_POST['title']));
        header("Location: index.php");
        exit;
    }

    if (isset($_POST['update_id'], $_POST['status'])) {
        $task->updateTask($_POST['update_id'], $_POST['status']);
        header("Location: index.php");
        exit;
    }

    if (isset($_POST['delete_id'])) {
        $task->deleteTask($_POST['delete_id']);
        header("Location: index.php");
        exit;
    }

    $tasks = $task->getTasks();

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Daily Task Management</title>
</head>
<body>

    <h2>Daily Task Management System</h2>

    <form method="POST">
        <input type="text" name="title" placeholder="Enter your task">
        <button type="submit">Add Task</button>
    </form>

    <h3>My Tasks</h3>

    <?php foreach ($tasks as $item): ?>

        <p>
            <?php echo htmlspecialchars($item['title']); ?>
            - <?php echo htmlspecialchars($item['status']); ?>
        </p>

        <form method="POST">
            <input type="hidden" name="update_id"
                   value="<?php echo $item['id']; ?>">

            <select name="status">
                <option value="Pending"
                    <?php echo $item['status'] === 'Pending' ? 'selected' : ''; ?>>
                    Pending
                </option>

                <option value="Completed"
                    <?php echo $item['status'] === 'Completed' ? 'selected' : ''; ?>>
                    Completed
                </option>
            </select>

            <button type="submit">Update</button>
        </form>

        <form method="POST">
            <input type="hidden" name="delete_id"
                   value="<?php echo $item['id']; ?>">

            <button type="submit"
                onclick="return confirm('Are you sure you want to delete this task?')">
                Delete
            </button>
        </form>

    <?php endforeach; ?>

</body>
</html>


