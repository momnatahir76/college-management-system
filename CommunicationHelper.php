<?php
// dashboards/CommunicationHelper.php

class CommunicationHelper {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    /**
     * Get or create a unique conversation room between parent, teacher, and student
     */
    public function getOrCreateConversation($parentId, $teacherId, $studentId) {
        $parentId = mysqli_real_escape_string($this->db, $parentId);
        $teacherId = mysqli_real_escape_string($this->db, $teacherId);
        $studentId = mysqli_real_escape_string($this->db, $studentId);

        // Check if a conversation room already exists to prevent duplicates
        $query = "SELECT id FROM conversations 
                  WHERE parent_id = '$parentId' AND teacher_id = '$teacherId' AND student_id = '$studentId' LIMIT 1";
        $result = mysqli_query($this->db, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            return $row['id'];
        }

        // If it doesn't exist, create a new room record
        $insert = "INSERT INTO conversations (parent_id, teacher_id, student_id) 
                   VALUES ('$parentId', '$teacherId', '$studentId')";
        if (mysqli_query($this->db, $insert)) {
            return mysqli_insert_id($this->db);
        }
        return false;
    }

    /**
     * Fetch all message history for a specific conversation room
     */
    public function getMessages($conversationId) {
        $conversationId = mysqli_real_escape_string($this->db, $conversationId);
        $query = "SELECT * FROM messages WHERE conversation_id = '$conversationId' ORDER BY created_at ASC";
        return mysqli_query($this->db, $query);
    }

    /**
     * Save a new text message entry to the database
     */
    public function sendMessage($conversationId, $senderId, $senderType, $messageBody) {
        $conversationId = mysqli_real_escape_string($this->db, $conversationId);
        $senderId = mysqli_real_escape_string($this->db, $senderId);
        $senderType = mysqli_real_escape_string($this->db, $senderType); // 'parent' or 'teacher'
        $messageBody = mysqli_real_escape_string($this->db, $messageBody);

        if (empty($messageBody)) return false;

        $query = "INSERT INTO messages (conversation_id, sender_id, sender_type, body, is_read) 
                  VALUES ('$conversationId', '$senderId', '$senderType', '$messageBody', 0)";
        return mysqli_query($this->db, $query);
    }
}
?>