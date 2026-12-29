<?php

namespace Enrollment;

class EnrollFacade
{


    //Un array con todas los nombres  clases que puede invocar esta facade
    private static array $services = [
        EnrollmentService::class,
        StudentService::class,
        AcademicRecordService::class,
        AccountService::class,
        NotificationService::class
    ];

    /**
     * Al recibir un método que no tiene implementado se ejectua este método mágico

     * Solo queda verificar ese método de cuál de las clases es e invocarlo
     *
     *
     *
     * @param string $method
     * @param array $arguments
     * @return void
     */
    public static function __callStatic(string $method, array $arguments){
            //Buscamos la clase que tiene el método que hemos invocado
            foreach(self::$services as $class){
                if (method_exists($class, $method)) {
                    $service = new $class();
                    return $service->$method(...$arguments);
                }
            }

            //Si el método no existe lanzamos una excepción avisándolo
            throw new \BadMethodCallException("El método $method no existe");




    }

}