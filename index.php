<?php


require __DIR__."/vendor/autoload.php";

use Enrollment\StudentService;
use Enrollment\EnrollmentService;
use Enrollment\AcademicRecordService;
use Enrollment\AccountService;
use Enrollment\NotificationService;



$student = "Alicia";
$msj ="Bienvenida a este centro de estudios";

//Sin facade.
//Inicializamos objetos
$studentService = new StudentService();
$studentEnroll= new EnrollmentService();
$studentAcademicRecord = new AcademicRecordService();
$studentAccount = new AccountService();
$studentNotification = new NotificationService();


//Realizamos acciones


//Recogemos datos del estudiante
echo "<h1>".$studentService->register($student)."</h1>";

//Matriculamos
echo "<h1>".$studentEnroll->enroll($student)."</h1>";

//Creamos expediente académico
echo "<h1>".$studentAcademicRecord->createAcademicRecord($student)."</h1>";

//Damos de alta con una cuenta en nuestra app de centro
echo "<h1>".$studentAccount->createCountApp($student)."</h1>";

//Enviamos un mensaje al estudiante
echo "<h1>".$studentNotification->send($student, $msj)."</h1>";




