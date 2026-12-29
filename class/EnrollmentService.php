<?php

namespace Enrollment;
class EnrollmentService
{
    /**
     * @param string $studnet
     * @return string Matricular al estudiante
     */

    public function enroll(string $studnet):string{
        return "El estudiante $studnet ha sido matriculado";
    }

}