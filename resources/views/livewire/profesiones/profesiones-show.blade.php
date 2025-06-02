<div>

    <h2>Detalle de Datos: {{ $dato->nombres }} {{ $dato->apellido_pat }}</h2>

    <p><strong>Grado:</strong> {{ $dato->grado }}</p>
    <p><strong>Especialidad:</strong> {{ $dato->especialidad }}</p>
    <hr>
    <h3>Información Relacionada:</h3>

    <p>
        <strong>Asistencia:</strong>
        @if($dato->asistencias)
            {{ $dato->asistencias->nombre_campo_descriptivo_asistencia }} @else
            No asignada
        @endif
    </p>

    <p>
        <strong>Evento:</strong>
        @if($dato->eventos)
            {{ $dato->eventos->nombre_campo_descriptivo_evento }} @else
            No asignado
        @endif
    </p>

    <p>
        <strong>Profesión:</strong>
        @if($dato->profesiones)
            {{ $dato->profesiones->nombre_campo_descriptivo_profesion }}
        @else
            No asignada
        @endif
    </p>
</div>
