# Patrón de diseño Facade

Ejemplo didáctico en PHP para comprender el patrón de diseño **Facade**, simulando el proceso de matriculación de un estudiante en un centro educativo.

## Servicios

| Clase | Responsabilidad |
|---|---|
| `StudentService` | Registrar al estudiante. |
| `EnrollmentService` | Matricular al estudiante. |
| `AcademicRecordService` | Crear su expediente académico. |
| `AccountService` | Crear su cuenta de usuario. |
| `NotificationService` | Enviar una notificación. |

Cada clase tendrá un único método que retornará un texto para emular la acción.

## Ramas del proyecto

- `main`: implementación sin Facade.
- `with-facade`: implementación utilizando Facade.

## Implementación actual: con Facade

El cliente accede a los servicios mediante una interfaz común, proporcionada por la clase `EnrollFacade`, sin necesidad de instanciar directamente los servicios.


## Instalación y ejecución

```bash
composer install
php -S localhost:8000
```

Acceder a http://localhost:8000.

## Otras consideraciones
Como he comentado anteriormente, las operaciones son simuladas,no se guardan datos en las bd, ni se envían email,  solo retorna un  texto

Se utiliza psr-4 de composer para el autoload

