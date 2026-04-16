<!DOCTYPE html>
<html>
<head>
    <title>Detalle de Cita</title>
</head>
<body>

<h1>Detalle de la Cita</h1>

<p><strong>Fecha:</strong> {{ $appointment->appointment_date }}</p>
<p><strong>Servicio:</strong> {{ $appointment->service->name ?? 'N/A' }}</p>
<p><strong>Estado:</strong> {{ $appointment->status }}</p>

<a href="{{ route('appointments.index') }}">Volver</a>

</body>
</html>
