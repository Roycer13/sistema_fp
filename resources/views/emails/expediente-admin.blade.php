@component('mail::message')
# Nuevo expediente

Se adjunta el reporte del expediente de **{{ $datos->user->name ?? 'Usuario' }}**.
**Porcentaje global:** {{ $percent }}%

Gracias,<br>
TAM
@endcomponent

