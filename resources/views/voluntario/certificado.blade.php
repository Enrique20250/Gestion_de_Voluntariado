<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado de participación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .certificado {
            max-width: 800px;
            margin: auto;
            padding: 50px;
            background: white;
            border: 8px double #1D4ED8;
            text-align: center;
        }

        h1 {
            color: #1D4ED8;
        }

        .nombre {
            font-size: 28px;
            font-weight: bold;
            margin: 30px 0;
        }

        .detalle {
            margin: 15px 0;
            font-size: 18px;
        }

        button {
            margin-top: 25px;
            padding: 12px 20px;
            background: #1D4ED8;
            color: white;
            border: none;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            button {
                display: none;
            }

            .certificado {
                border: 8px double #1D4ED8;
            }
        }
    </style>
</head>
<body>
    <div class="certificado">
        <h1>Certificado de Participación</h1>

        <p>Se certifica que</p>

        <div class="nombre">
            {{ $inscripcion->usuario->name }}
        </div>

        <p>participó satisfactoriamente en la actividad de voluntariado:</p>

        <h2>{{ $inscripcion->actividad->nombre }}</h2>

        <p class="detalle">
            Fecha: {{ $inscripcion->actividad->fecha }}
        </p>

        <p class="detalle">
            Lugar: {{ $inscripcion->actividad->ubicacion }}
        </p>

        <p>En reconocimiento a su participación y compromiso voluntario.</p>

        <button onclick="window.print()">Imprimir certificado</button>
    </div>
</body>
</html>