<?php
session_start();
use classes\Task;
include 'partials/header.php';
include 'config/Database.php';
include 'classes/Task.php';

$database = new Database();
$conn = $database->connect();
$todo = new Task($conn);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["add_task"])) {
        if (!empty($_POST["task"])) {
            $todo->task = htmlspecialchars($_POST["task"]);
            $result = $todo->create();
            if ($result) {
                $_SESSION['message'] = "Task Added Successfully";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Task Could Not Be Added!";
                $_SESSION['message_type'] = "error";
            }
        } else {
            $_SESSION['message'] = "Please Enter Some Title For Task!";
            $_SESSION['message_type'] = "error";
        }

    } else if (isset($_POST["delete_task"])) {
        if (isset($_POST["id"])) {
            $todo->id = htmlspecialchars($_POST["id"]);
            $result = $todo->delete();
            if ($result) {
                $_SESSION['message'] = "Task Deleted Successfully";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Task Could Not Be Deleted!";
                $_SESSION['message_type'] = "error";
            }
        } else {
            $_SESSION['message'] = "Task Could Not Be Deleted!";
            $_SESSION['message_type'] = "error";
        }
    } else if (isset($_POST["undo_complete_task"])) {
        if (isset($_POST["id"])) {
            $todo->id = htmlspecialchars($_POST["id"]);
            $result = $todo->setStatus(0);
            if ($result) {
                $_SESSION['message'] = "Task Marked Completed";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Task Could Not Marked As Completed!";
                $_SESSION['message_type'] = "error";
            }
        }
    } else if (isset($_POST["complete_task"])) {
        if (isset($_POST["id"])) {
            $todo->id = htmlspecialchars($_POST["id"]);
            $result = $todo->setStatus(1);
            if ($result) {
                $_SESSION['message'] = "Task Marked Incompleted!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Task Could Not Be Marked As Incompleted!";
                $_SESSION['message_type'] = "error";
            }
        }
    }
}
$tasks = $todo->read();
?>
<?php include 'partials/notifications.php'; ?>
<!-- Main Content Container -->
<div class="container">
    <h1>Todo App</h1>

    <!-- Add Task Form -->
    <form method="POST">
        <input type="text" name="task" placeholder="Enter a new task">
        <button type="submit" name="add_task">Add Task</button>
    </form>

    <!-- Display Tasks -->
    <ul>
        <?php while ($task = $tasks->fetch_assoc()): ?>
        <li class="<?php echo $task['is_completed'] === 1 ? "completed" : "" ?>">
            <span class="<?php echo $task['is_completed'] === 1 ? "completed" : "" ?>"><?php echo $task['task'] ?></span>
            <div>
                <?php if($task['is_completed'] === 0): ?>
                    <!-- Complete Task -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                        <button class="complete" type="submit" name="complete_task">Complete</button>
                    </form>
                <?php else: ?>
                    <!-- Undo Completed Task -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                        <button class="undo" type="submit" name="undo_complete_task">Undo</button>
                    </form>
                <?php endif; ?>
                <!-- Delete Task -->
                <form method="POST" style="display:inline;" onsubmit="return confirm('Are You Sure You Want To Delete This Task?')">
                    <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                    <button class="delete" type="submit" name="delete_task">Delete</button>
                </form>
            </div>
        </li>
        <?php endwhile; ?>
    </ul>
</div>

<?php include 'partials/footer.php'; ?>