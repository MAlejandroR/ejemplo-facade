<?php

namespace Enrollment;

class AcademicRecordService
{
    /**
     * @param string $student
     * @return string Creaer un expediente académico en el centro
     */
    public function createAcademicRecord(string $student):string{
        return "El expediente académico de $student ha sido creado";
    }

}