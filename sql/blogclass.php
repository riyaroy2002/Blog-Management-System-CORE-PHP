<?php
class Blog
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getBlogById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM blogs WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateBlog($id, $title, $subtitle, $content, $image, $status)
    {
        $stmt = $this->pdo->prepare("
            UPDATE blogs
            SET title    = :title,
                subtitle = :subtitle,
                content  = :content,
                image    = :image,
                status   = :status
            WHERE id     = :id
        ");
        $stmt->execute([
            ':title'    => $title,
            ':subtitle' => $subtitle,
            ':content'  => $content,
            ':image'    => $image,
            ':status'   => $status,
            ':id'       => $id
        ]);
    }

    public function deleteBlog($id)
    {
        // Optional: Delete blog image first
        $stmt = $this->pdo->prepare("SELECT image FROM blogs WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $blog = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($blog && !empty($blog['image']) && file_exists('../uploads/' . $blog['image'])) {
            unlink('../uploads/' . $blog['image']); // Delete image
        }

        // Delete blog from DB
        $stmt = $this->pdo->prepare("DELETE FROM blogs WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}
