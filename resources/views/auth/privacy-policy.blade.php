<!DOCTYPE html>
<html lang="en">

<head>
    <title>Toksta | Privacy Policy</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{ asset('assets/logo/custom-2.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('assets/media/logos/favicon.png') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <style>
        body {
            /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .terms-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .terms-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 50px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .terms-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 3px solid #667eea;
        }

        .terms-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .terms-header .logo {
            max-height: 60px;
            margin-bottom: 20px;
        }

        .terms-content {
            color: #4a5568;
            line-height: 1.8;
            font-size: 1rem;
        }

        .terms-content h1,
        .terms-content h2,
        .terms-content h3,
        .terms-content h4 {
            color: #2d3748;
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .terms-content h1 {
            font-size: 2rem;
        }

        .terms-content h2 {
            font-size: 1.5rem;
        }

        .terms-content h3 {
            font-size: 1.25rem;
        }

        .terms-content p {
            margin-bottom: 15px;
        }

        .terms-content ul,
        .terms-content ol {
            margin-bottom: 15px;
            padding-left: 30px;
        }

        .terms-content li {
            margin-bottom: 8px;
        }

        .terms-content a {
            color: #667eea;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .terms-content a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .language-selector {
            text-align: center;
            margin-bottom: 20px;
        }

        .language-selector .btn {
            margin: 0 5px;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .language-selector .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        .language-selector .btn-outline-primary {
            border: 2px solid #667eea;
            color: #667eea;
            background: transparent;
        }

        .language-selector .btn-outline-primary:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
            color: white;
        }

        .back-link {
            text-align: center;
            margin-top: 30px;
        }

        .back-link a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 12px 30px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .back-link a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #cbd5e0;
        }

        @media (max-width: 768px) {
            .terms-card {
                padding: 30px 20px;
            }

            .terms-header h1 {
                font-size: 2rem;
            }

            .terms-content {
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>
    <div class="terms-container">
        <div class="language-selector">
            <a href="{{ route('privacy.policy', ['lang' => 'en']) }}"
                class="btn {{ $language === 'en' ? 'btn-primary' : 'btn-outline-primary' }}">
                English
            </a>
            <a href="{{ route('privacy.policy', ['lang' => 'de']) }}"
                class="btn {{ $language === 'de' ? 'btn-primary' : 'btn-outline-primary' }}">
                Deutsch
            </a>
        </div>

        <div class="terms-card">
            <div class="terms-header">
                <img alt="Logo" src="{{ asset('assets/media/logos/logo.png') }}" class="logo" />
                <h1>{{ $language === 'de' ? 'Datenschutzrichtlinie' : 'Privacy Policy' }}</h1>
            </div>

            <div class="terms-content">
                @if (!empty($privacyPolicyContent))
                    {!! $privacyPolicyContent !!}
                @else
                    <div class="empty-state">
                        <i class="bi bi-file-text"></i>
                        <h3>{{ $language === 'de' ? 'Keine Datenschutzrichtlinie verfügbar' : 'No Privacy Policy Available' }}
                        </h3>
                        <p>{{ $language === 'de' ? 'Die Datenschutzrichtlinie wird bald aktualisiert.' : 'Privacy policy will be updated soon.' }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>
</body>

</html>
