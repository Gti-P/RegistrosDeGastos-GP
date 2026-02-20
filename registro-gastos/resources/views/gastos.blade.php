<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Gastos del Día</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            background: linear-gradient(135deg, #4b0082, #6a0dad);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        .card-custom {
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .title {
            font-family: 'Playfair Display', serif;
            color: #4b0082;
        }

        .btn-purple {
            background-color: #6a0dad;
            color: white;
            border-radius: 10px;
        }

        .btn-purple:hover {
            background-color: #4b0082;
            color: white;
        }

        .table thead {
            background-color: #6a0dad;
            color: white;
        }

        .total-box {
            background-color: #f3e8ff;
            border-left: 5px solid #6a0dad;
            padding: 15px;
            border-radius: 10px;
            font-weight: 500;
        }

        .form-control:focus {
            border-color: #6a0dad;
            box-shadow: 0 0 0 0.2rem rgba(106, 13, 173, 0.25);
        }

        .fade-in-row {
            animation: fadeInUp 0.5s ease-in-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-outline-danger {
            transition: all 0.3s ease;
        }

        .btn-outline-danger:hover {
            transform: scale(1.05);
        }
    </style>
    
</head>
<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card card-custom p-4">

                <h2 class="text-center mb-4 title">
                    Registro de Gastos del Día
                </h2>

                {{-- ERRORES --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORMULARIO --}}
                <form action="{{ route('gastos.store') }}" method="POST" class="row g-3">
                    @csrf

                    <div class="col-md-7">
                        <label class="form-label">Descripción</label>
                        <input type="text" name="descripcion" class="form-control" placeholder="Ej: Almuerzo" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Monto</label>
                        <input type="number" step="0.01" name="monto" class="form-control" placeholder="0.00" required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-purple w-100">
                            Agregar
                        </button>
                    </div>
                </form>

                {{-- MENSAJE SUCCESS CON ANIMACIÓN --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- TABLA --}}
                @if(count($gastos) > 0)

                <hr class="my-4">

                <h4 class="mb-3 text-secondary">
                    Gastos Registrados
                </h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Descripción</th>
                                <th>Monto</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($gastos as $index => $gasto)
                                <tr class="fade-in-row">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $gasto['descripcion'] }}</td>
                                    <td class="fw-semibold">
                                        $ {{ number_format($gasto['monto'], 2) }}
                                    </td>
                                    <td>
                                        <form action="{{ route('gastos.eliminar', $index) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                    {{-- TOTAL --}}
                    <div class="total-box mt-3">
                        Total acumulado: 
                        <span class="fs-5">
                            $ {{ number_format($total, 2) }}
                        </span>
                    </div>

                    {{-- BOTÓN LIMPIAR --}}
                    <form action="{{ route('gastos.limpiar') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            Limpiar Gastos
                        </button>
                    </form>

                @endif

            </div>

        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>