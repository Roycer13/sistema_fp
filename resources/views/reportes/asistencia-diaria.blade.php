<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Diario de Asistencias</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 25px;
            background: #f5f5f5;
        }

        /* Tarjeta principal */
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #ddd;
            box-shadow: 0 0 8px rgba(0,0,0,0.15);
        }

        /* Encabezado institucional */
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            vertical-align: middle;
        }

        .title-main {
            text-align: center;
            font-weight: bold;
            color: #003366;
        }

        .subtitle-main {
            text-align: center;
            font-weight: bold;
            color: #555;
            margin-top: 3px;
        }

        hr.line {
            border: 0;
            height: 2px;
            background: #003366;
            margin: 10px 0 20px 0;
        }

        /* Título del reporte */
        .report-title {
            text-align: center;
            color: #003366;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        /* Tabla principal */
        table.report {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table.report th {
            background: linear-gradient(90deg, #003366, #335577);
            color: #FFE08A;
            font-size: 12px;
            padding: 8px;
            border: 1px solid #003366;
        }

        table.report td {
            padding: 6px;
            font-size: 11.5px;
            border: 1px solid #999;
        }

        /* Estados de color */
        .estado-ok {
            background: #1E5631;
            color: white;
            font-weight: bold;
        }

        .estado-falta-salida {
            background: #FFB300;
            color: #000;
            font-weight: bold;
        }

        .estado-falta-ingreso {
            background: #FF6F00;
            color: white;
            font-weight: bold;
        }

        .estado-sin-marcaciones {
            background: #B71C1C;
            color: white;
            font-weight: bold;
        }

        /* FIRMAS (OPCIONAL) */
        .firmas {
            margin-top: 50px;
            width: 100%;
        }

        .firma-box {
            width: 40%;
            display: inline-block;
            text-align: center;
            margin-top: 40px;
        }

        .firma-line {
            border-top: 1px solid #333;
            width: 80%;
            margin: 0 auto;
            padding-top: 5px;
            font-size: 11px;
            font-weight: bold;
        }

    </style>
</head>

<body>

<div class="card">

    <!-- ENCABEZADO -->
    <table class="header-table">
        <tr>
            <td style="width: 20%; text-align: left;">
                <img src="{{ public_path('images/image.png') }}" width="90">
            </td>

            <td style="width: 80%; text-align: center;">
                <div class="title-main" style="font-size: 18px;">
                    HOJA DE VIDA – TRANSPORTE AÉREO MILITAR
                </div>

                <div class="subtitle-main" style="font-size: 14px;">
                    EMPRESA PÚBLICA
                </div>
            </td>
        </tr>
    </table>

    <hr class="line">

    <!-- TÍTULO -->
    <div class="report-title">
        REPORTE DIARIO DE ASISTENCIAS — {{ \Carbon\Carbon::now()->format('d/m/Y') }}
    </div>

    <!-- TABLA -->
    <table class="report">
        <thead>
            <tr>
                <th style="width: 8%;">N°</th>
                <th style="width: 52%;">Nombre Completo</th>
                <th style="width: 40%;">Estado</th>
            </tr>
        </thead>

        <tbody>
        @foreach($reporte as $i => $fila)

            @php
                $clase = match(true) {
                    $fila['observacion'] === 'OK' => 'estado-ok',
                    str_contains($fila['observacion'], 'Falta salida') => 'estado-falta-salida',
                    str_contains($fila['observacion'], 'Falta ingreso') => 'estado-falta-ingreso',
                    default => 'estado-sin-marcaciones',
                };
            @endphp

            <tr>
                <td style="text-align: center;">{{ $i + 1 }}</td>

                <td>{{ $fila['nombre'] }}</td>

                <td class="{{ $clase }}" style="text-align: center;">
                    {{ strtoupper($fila['observacion']) }}
                </td>
            </tr>

        @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; background-color: #f3f4f6; padding: 15px; border-left: 4px solid #1e3a8a;">
        <h4 style="margin: 0 0 10px 0; color: #1e3a8a;">RESUMEN DEL DÍA</h4>
        <p style="margin: 0; font-size: 11px;">
            <strong>Total Personal:</strong> {{ count($reporte) }} &nbsp;|&nbsp;
            <strong>Asistencias Correctas (OK):</strong> {{ collect($reporte)->where('observacion', 'OK')->count() }} &nbsp;|&nbsp;
            <strong>Observados:</strong> {{ collect($reporte)->where('observacion', '!=', 'OK')->count() }}
        </p>
    </div>

    <div class="firmas">
        <div class="firma-box" style="float: left;">
            <div class="firma-line">
                RESPONSABLE DE RR.HH.
            </div>
        </div>
        <div class="firma-box" style="float: right;">
            <div class="firma-line">
                V° B° GERENCIA
            </div>
        </div>
        <div style="clear: both;"></div>
    </div>

</div>

</body>
</html>
