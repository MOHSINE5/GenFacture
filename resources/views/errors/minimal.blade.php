<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        <style>
            :root {
                --primary: #4f46e5;

                --bg-gradient: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0fdf4 100%);
                --glass: rgba(255, 255, 255, 0.7);
                --text-main: #1e293b;
                --text-muted: #64748b;
            }

            body {
                font-family: 'Outfit', sans-serif;
                background: var(--bg-gradient);
                background-attachment: fixed;
                color: var(--text-main);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0;
                padding: 2rem;
                line-height: 1.6;
            }

            .error-container {
                max-width: 600px;
                width: 100%;
                text-align: center;
                background: var(--glass);
                backdrop-filter: blur(12px);
                padding: 4rem 2rem;
                border-radius: 32px;
                border: 1px solid rgba(255, 255, 255, 0.5);
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
                animation: fadeInUp 0.8s ease-out;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .error-code {
                font-size: clamp(5rem, 15vw, 8rem);
                font-weight: 800;
                background: linear-gradient(to right, var(--primary), var(--secondary));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 0.5rem;
                line-height: 1;
            }

            .error-message {
                font-size: 1.5rem;
                font-weight: 600;
                color: var(--text-main);
                margin-bottom: 1.5rem;
            }

            .error-description {
                font-size: 1rem;
                color: var(--text-muted);
                margin-bottom: 2.5rem;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            }

            .btn {
                display: inline-block;
                padding: 0.8rem 2rem;
                border-radius: 50px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
                cursor: pointer;
                border: none;
                background: var(--primary);
                color: white;
                box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
                background: #4338ca;
            }

            .illustration {
                margin-bottom: 2rem;
                font-size: 4rem;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="illustration">
                @yield('icon')
            </div>
            <div class="error-code">
                @yield('code')
            </div>

            <div class="error-message">
                @yield('message')
            </div>

            <p class="error-description">
                @yield('description')
            </p>

            <a href="{{ url('/dashboard') }}" class="btn">
                Retour à l'accueil
            </a>
        </div>
    </body>
</html>
