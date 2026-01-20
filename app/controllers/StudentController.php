<?php


require_once __DIR__ . '/../models/Student.php';

class StudentController {
    private $studentModel;

    public function __construct() {
        $this->studentModel = new Student();
    }

    public function index() {
        $students = $this->studentModel->all();
        return ['view' => 'students/index', 'data' => ['students' => $students]];
    }

    public function create() {
        return ['view' => 'students/create', 'data' => []];
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $course = trim($_POST['course'] ?? '');

            if (!empty($name) && !empty($email) && !empty($course)) {
                $this->studentModel->create($name, $email, $course);
                header("Location: /?page=index");
                exit;
            } else {
                // You can add error handling here later
            }
        }
        header("Location: /?page=create");
        exit;
    }

    public function edit($id) {
        $student = $this->studentModel->find($id);
        if (!$student) {
            die("Student not found");
        }
        return ['view' => 'students/edit', 'data' => ['student' => $student]];
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $course = trim($_POST['course'] ?? '');

            if (!empty($name) && !empty($email) && !empty($course)) {
                $this->studentModel->update($id, $name, $email, $course);
                header("Location: /?page=index");
                exit;
            }
        }
        header("Location: /?page=edit&id=$id");
        exit;
    }

    public function delete($id) {
        $this->studentModel->delete($id);
        header("Location: /?page=index");
        exit;
    }
}