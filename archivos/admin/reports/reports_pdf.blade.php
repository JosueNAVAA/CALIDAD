<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Evaluaciones</title>
    
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
       
        :root {
            --main-color: #863115; 
            --dark-text: #1f2937;
            --light-bg: #e5e7eb;
        }

        
        body { 
            font-family: sans-serif; 
            font-size: 10pt; 
            margin: 40px; 
        }
        
        .header-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .header-container img {
            width: 150px; 
            height: auto;
            margin-bottom: 15px;
        }
        
        h2 { 
            font-size: 16pt; 
            color: var(--main-color); 
            margin-top: 0; 
            margin-bottom: 15px;
            border-bottom: 2px solid var(--main-color); 
            padding-bottom: 5px;
            text-align: left; 
        }
        
       
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #d1d5db; 
            padding: 8px 10px; 
            text-align: left; 
            font-size: 9pt; 
        }
        th { 
            background-color: var(--light-bg); 
            font-weight: bold; 
            color: var(--dark-text); 
        }
        
       
        .score-badge { 
            display: inline-block; 
            padding: 4px 8px; 
            border-radius: 5px; 
            font-weight: bold; 
            font-size: 9pt;
            text-align: center;
        }
        .bg-green { background-color: #d1fae5; color: #065f46; }
        .bg-yellow { background-color: #fef3c7; color: #b45309; }
        .bg-red { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

   

       

    <h2>Detalle de Evaluaciones</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Curso Evaluado</th>
                <th>Docente</th>
                <th>Evaluado por (ID Usuario)</th>
                <th style="text-align: center;">Puntuación Promedio</th>
                <th>Fecha de Envío</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($evaluations as $evaluation)
                @php
                    $score = floatval($evaluation->average_score);
                    
                    if ($score >= 4.0) {
                        $class = 'bg-green';
                    } elseif ($score >= 3.0) {
                        $class = 'bg-yellow';
                    } else {
                        $class = 'bg-red';
                    }
                @endphp
                <tr>
                    <td>{{ $evaluation->id }}</td>
                    <td>{{ $evaluation->course->name ?? 'N/A' }}</td>
                    <td>{{ $evaluation->course->teacher->name ?? 'N/A' }}</td>
                    <td>{{ $evaluation->user->id }}</td>
                    <td style="text-align: center;">
                        <span class="score-badge {{ $class }}">
                            {{ $evaluation->average_score }} / 5.0
                        </span>
                    </td>
                
                    <td>{{ $evaluation->created_at->timezone('America/Guayaquil')->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">No hay evaluaciones para reportar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>