<?php

namespace Enrollment;
class NotificationService
{
    /**
     * @param string $student
     * @param string $msj
     * @return string Enviar una notificación por correo al estudiante
     */
    public function send (string $student, string $msj):string{
        return "Se está enviando una notificación $msj a $student";
    }

}