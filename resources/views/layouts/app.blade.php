<!DOCTYPE html>
<html>
<head>
    <title>Dapur Rumahan Penuh Cita Rasa - CRUD Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Google Font untuk kesan Homey --}}
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            /* Warna Latar Belakang Hangat */
            background-color: #fcfaf8; 
            font-family: 'Quicksand', sans-serif;
            color: #333;
        }
        .container {
            padding-top: 4rem;
            padding-bottom: 4rem;
        }
        h2 {
            /* Warna Hijau Sage Tua */
            color: #4c6d67; 
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
        .card {
            border: 1px solid #e0e0e0;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }
        .card:hover {
            /* Efek interaktif saat di-hover */
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            /* Warna Tombol Primer: Coklat Tanah */
            background-color: #8b4513;
            border-color: #8b4513;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #a0522d;
            border-color: #a0522d;
        }
        .alert-success {
            /* Warna Hijau Sage Muda untuk alert */
            background-color: #e6f0e3;
            border-color: #c9e6c3;
            color: #4c6d67;
            font-weight: 600;
        }
        
        /* Animasi Sederhana */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animated-content {
            animation: fadeIn 0.8s ease-out;
        }
    </style>
</head>
<body>
    <div class="container animated-content">
        <h2 class="text-center">🍚 Dapur Rumahan Penuh Cita Rasa 🍽️</h2>

        {{-- ALERT SUKSES --}}
        @if(session('success'))
        <div id="alertMessage" class="alert alert-success alert-dismissible fade show"
        role="alert">
            {{ session('success') }}
        </div>
        <script>
            setTimeout( () => {
                const alertBox = document.getElementById('alertMessage');
                if (alertBox) {
                    alertBox.classList.remove('show');
                    alertBox.classList.add('fade');
                    setTimeout( () => alertBox.remove(), 500); 
                }
            }, 3000);
        </script>
        @endif
        {{-- END ALERT --}}

        @yield('content')
    </div>
</body>
</html>