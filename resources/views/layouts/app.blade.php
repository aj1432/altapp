<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio')</title>
    <link rel="stylesheet" href="/css/portfolio.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="page">
        <header class="hero">
            <nav class="hero__nav">
                <span class="logo">AltApp</span>
                <div class="hero__links">
                    <a href="#work">Work</a>
                    <a href="#about">About</a>
                    <a href="#contact">Contact</a>
                </div>
            </nav>
            <div class="hero__content">
                @yield('hero')
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="footer" id="contact">
            <div>
                <h3>Let's build something remarkable.</h3>
                <p>Available for freelance projects and product collaborations.</p>
            </div>
            <div class="footer__cta">
                <a class="button button--light" href="mailto:hello@altapp.dev">hello@altapp.dev</a>
                <div class="footer__socials">
                    <a href="https://www.linkedin.com">LinkedIn</a>
                    <a href="https://github.com">GitHub</a>
                    <a href="https://dribbble.com">Dribbble</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
