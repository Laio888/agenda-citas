<!DOCTYPE html>
<html>
<head>
    <title>Crear Cita</title>
</head>
<body>

<h1>Crear Cita</h1>

@if ($errors->any())
    <div style="color:red">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('appointments.store') }}" method="POST">
    @csrf

    <label>Servicio:</label>
    <select name="service_id">
        @foreach ($services as $service)
            <option value="{{ $service->id }}">
                {{ $service->name }} - ${{ $service->price }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Fecha:</label>
    <input type="datetime-local" name="appointment_date">

    <br><br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('appointments.index') }}">Volver</a>

</body>
</html>
