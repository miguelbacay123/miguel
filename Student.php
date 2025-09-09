<?php
require_once '../includes/functions.php';

class Student {
    public $id;
    public $name;
    public $email;
    public $course;
    public $grade;

    public function __construct($id, $name, $email, $course) {
        $this->id = $id;
        $this->name = formatName($name);
        $this->email = strtolower($email);
        $this->course = strtoupper($course);
        $this->grade = generateGrade();
    }

    public function display() {
        return "
            <div class='student-card'>
                <p><strong>ID:</strong> {$this->id}</p>
                <p><strong>Name:</strong> {$this->name}</p>
                <p><strong>Email:</strong> {$this->email}</p>
                <p><strong>Course:</strong> {$this->course}</p>
                <p><strong>Grade:</strong> {$this->grade}</p>
            </div>
        ";
    }

    public function isValid() {
        return strlen($this->id) > 0 && isValidEmail($this->email);
    }
}
?>
