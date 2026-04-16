<!DOCTYPE html>
<html>
<head>
    <title>Citas</title>
</head>
<body>

<h1>Lista de Citas</h1>

<a href="{{ route('appointments.create') }}">Crear nueva cita</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach ($appointments as $appointment)
    <div style="margin-top:10px; border:1px solid #ccc; padding:10px;">
        <p><strong>Fecha:</strong> {{ $appointment->appointment_date }}</p>
        <p><strong>Servicio:</strong> {{ $appointment->service->name ?? 'N/A' }}</p>

        <a href="{{ route('appointments.show', $appointment->id) }}">Ver</a> |
        <a href="{{ route('appointments.edit', $appointment->id) }}">Editar</a>

        <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    </div>
@endforeach

</body>
</html>
