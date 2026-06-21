<?php
class UserModel extends Model
{
    public function __construct()
    {
        parent::__construct('default');
    }

    // Get all users
    public function getAllUsers()
    {
        //$stmt = $this->db->query("SELECT userid, roleid, email FROM user ORDER BY seqid ASC");
        $stmt = $this->db->query("SELECT userid, roleid, email FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalUsers()
    {
        $stmt = $this->db->prepare("SELECT count(*) as total FROM users where sstatus = :sstatus");
        $stmt->execute(['sstatus' => 'ACTIVE']);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    // Get a single user by ID
    public function getUserById($userid)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE userid = :id");
        $stmt->execute(['id' => $userid]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get username (login)
    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE userid = :userid and sstatus = :sstatus LIMIT 1");
        $stmt->execute(['userid' => $username, 'sstatus' => 'ACTIVE']);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Add a new user
    public function addUser($userid, $email)
    {
        $stmt = $this->db->prepare("INSERT INTO users (userid, email) VALUES (:userid, :email)");
        return $stmt->execute(['userid' => $userid, 'email' => $email]);
    }
}