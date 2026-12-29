<?php


require __DIR__."/vendor/autoload.php";


use Enrollment\EnrollFacade;



$student = "Alicia";
$msj ="Bienvenida a este centro de estudios";



//Realizamos acciones

//Ahora llamamos al método a través de la facade

//Recogemos datos del estudiante
echo "<h1>".EnrollFacade::register($student)."</h1>";

//Matriculamos
echo "<h1>".EnrollFacade::enroll($student)."</h1>";

//Creamos expediente académico
echo "<h1>".EnrollFacade::createAcademicRecord($student)."</h1>";

//Damos de alta con una cuenta en nuestra app de centro
echo "<h1>".EnrollFacade::createCountApp($student)."</h1>";

//Enviamos un mensaje al estudiante
echo "<h1>".EnrollFacade::send($student, $msj)."</h1>";




