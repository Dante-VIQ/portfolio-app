<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#101216">

    <title>{{ $title ?? 'Daniel Mwangi | Software Engineer & AI Systems Developer' }}</title>

    <meta name="description"
        content="@yield('meta_description', 'Daniel Mwangi Maina — Software Engineer and AI Systems Developer building practical software products, backend systems and AI-powered solutions.')">

    <meta property="og:type" content="website">
    <meta property="og:title"
        content="@yield('meta_title', 'Daniel Mwangi Maina | Software Engineer & AI Systems Developer')">
    <meta property="og:description"
        content="@yield('meta_description', 'Software engineering, backend development and AI systems.')">
    <meta property="og:url" content="{{ url()->current() }}">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('meta_title', 'Daniel Mwangi Maina | Software Engineer')">
    <meta name="twitter:description"
        content="@yield('meta_description', 'Software engineering, backend development and AI systems.')">


<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "Person",
    "@id": "{{ config('app.url') }}#person",
    "name": "Daniel Mwangi Maina",
    "url": "{{ config('app.url') }}",
    "jobTitle": "Software Engineer and AI Systems Developer",
    "description": "Software engineer focused on backend engineering, full-stack development and AI-powered systems.",
    "knowsAbout": [
        "Software Engineering",
        "Backend Development",
        "PHP",
        "Laravel",
        "Python",
        "Artificial Intelligence",
        "Agentic AI",
        "Full-Stack Development",
        "DevOps"
    ]
}
</script>

<link rel="canonical" href="{{ rtrim(config('app.url'), '/') . request()->getPathInfo() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-[#101216] text-[#f4f2ed] antialiased">

    <header class="sticky top-0 z-50 border-b border-white/10 bg-[#101216]/90 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-10">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight">
                DM<span class="text-lime-400">.</span>
            </a>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-gray-400">
                <a href="#work" class="transition hover:text-white">Work</a>
                <a href="{{ route('expertise') }}" class="transition hover:text-emerald-400">Expertise</a>
                <a href="{{ route('about') }}" class="transition hover:text-emerald-400">About</a>
                <a href="{{ route('experience') }}" class="transition hover:text-emerald-400">
                    Experience
                </a>
                <a href="{{ route('home') }}#recruiters">
                    CV / Resume
                </a>
                <a href="#contact"
                    class="rounded-full border border-lime-400/50 px-5 py-2 text-lime-300 transition hover:bg-lime-400 hover:text-black">
                    Let's talk
                </a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-white/10">
        <div
            class="mx-auto flex max-w-7xl flex-col justify-between gap-4 px-6 py-8 text-sm text-gray-500 md:flex-row lg:px-10">
            <p>© {{ date('Y') }} Daniel Mwangi. All rights reserved.</p>
            <p>Building practical technology for real-world problems.</p>
        </div>
    </footer>


    @livewireScripts
    <script type="module">
        import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@11/dist/mermaid.esm.min.mjs';

        mermaid.initialize({
            startOnLoad: true,
            securityLevel: 'loose',
            theme: 'dark',
            flowchart: {
                htmlLabels: true,
                curve: 'basis',
                nodeSpacing: 35,
                rankSpacing: 50
            },
            themeVariables: {
                background: '#15181d',
                primaryColor: '#202832',
                primaryTextColor: '#f4f2ed',
                primaryBorderColor: '#64748b',
                lineColor: '#94a3b8',
                clusterBkg: '#191e25',
                clusterBorder: '#475569'
            }
        });
    </script>
</body>

</html>