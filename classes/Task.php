<?php

class Task
{
    private $db;

    public function __construct($database)
    {
        $this->db = $database;
    }

    public function addTask($title)
    {
        $date = new DateTime("now", new DateTimeZone("Asia/Kolkata"));

        $sql = "INSERT INTO tasks (title, created_at)
                VALUES (:title, :created_at)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':title' => $title,
            ':created_at' => $date->format('Y-m-d H:i:s')
        ]);

        echo "Task added successfully!";
    } public function getTasks()
{
    $sql = "SELECT * FROM tasks ORDER BY id DESC";

    $stmt = $this->db->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
  public function updateTask($id, $status)
{
    $sql = "UPDATE tasks SET status = :status WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        ':status' => $status,
        ':id' => $id
    ]);

    echo "Task updated successfully!";
} 
  public function deleteTask($id)
{
    $sql = "DELETE FROM tasks WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    echo "Task deleted successfully!";
}
  
}
