<!DOCTYPE html>
<html>
<head>
    <title>Editar Cita</title>
</head>
<body>

<h1>Editar Cita</h1>

<form action="{{ route('appointments.update', $appointment->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Servicio:</label>
    <select name="service_id">
        @foreach ($services as $service)
            <option value="{{ $service->id }}"
                {{ $appointment->service_id == $service->id ? 'selected' : '' }}>
                {{ $service->name }} - ${{ $service->price }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Fecha:</label>
    <input type="datetime-local" name="appointment_date"
           value="{{ date('Y-m-d\TH:i', strtotime($appointment->appointment_date)) }}">

    <br><br>

    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('appointments.index') }}">Volver</a>

</body>
</html>
