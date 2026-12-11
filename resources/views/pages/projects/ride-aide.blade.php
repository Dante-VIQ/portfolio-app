@extends('layouts.public')

@section('meta_title', 'Ride Aide | Full-Stack Software Development')
@section('meta_description', 'A case study of Daniel Mwangi Maina’s software development contribution to Ride Aide, a US non-emergency medical transportation business.')

@section('content')

{{-- Hero --}}
<section class="border-b border-white/10 bg-[#101216]">
    <div class="mx-auto max-w-6xl px-6 py-14">
        <a href="{{ route('home') }}#work"
           class="text-sm text-emerald-400 hover:text-emerald-300">
            ← Back to selected work
        </a>

        <p class="mt-12 text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
            Selected project / Full-Stack Development
        </p>

        <h1 class="mt-6 max-w-4xl text-4xl font-semibold leading-tight text-white md:text-7xl">
            Building digital infrastructure for transportation services.
        </h1>

        <p class="mt-8 max-w-2xl text-lg leading-8 text-gray-400">
            Contributing to the digital presence and software systems
            of a US-based non-emergency medical transportation business.
        </p>

        <div class="mt-12 grid gap-8 border-t border-white/10 pt-8 sm:grid-cols-3">
            <div>
                <p class="text-sm text-gray-500">Organization</p>
                <p class="mt-2 font-medium text-white">Ride Aide LLC</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Role</p>
                <p class="mt-2 font-medium text-white">Full-Stack Web Developer</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Period</p>
                <p class="mt-2 font-medium text-white">April 2025 – Present</p>
            </div>
        </div>
    </div>
</section>

{{-- Context --}}
<section class="border-b border-white/10">
    <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 md:grid-cols-2">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
                The context
            </p>
            <h2 class="mt-5 text-3xl font-semibold text-white">
                Connecting a transportation service with its customers online.
            </h2>
        </div>

        <div class="leading-8 text-gray-400">
            <p>
                Ride Aide operates in the non-emergency medical transportation
                sector in the United States. Its digital presence provides
                an online point of contact for people seeking transportation
                services.
            </p>
            <p class="mt-5">
                The engineering work involved developing and improving
                the company's public-facing website and contributing
                to its supporting application infrastructure.
            </p>
        </div>
    </div>
</section>

{{-- Engineering contribution --}}
<section class="border-b border-white/10 bg-[#111315]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            Engineering contribution
        </p>

        <h2 class="mt-5 max-w-3xl text-3xl font-semibold text-white">
            Developing maintainable web applications around real business needs.
        </h2>

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Public website development</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Developed the company's public-facing website using
                    Laravel and modern frontend technologies, with attention
                    to responsive layouts and clear service presentation.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Backend engineering</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Worked with Laravel application architecture, MySQL
                    database integration, authentication and REST API
                    development.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Frontend implementation</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Used Tailwind CSS and Alpine.js to build responsive
                    interfaces and interactive frontend experiences.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Performance and discoverability</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Worked on website performance, Core Web Vitals,
                    search engine optimization, accessibility and
                    mobile usability.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Technical stack --}}
<section class="border-b border-white/10">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            Technology
        </p>

        <h2 class="mt-5 text-3xl font-semibold text-white">
            Engineering stack
        </h2>

        <div class="mt-8 flex flex-wrap gap-3">
            @foreach ([
                'PHP',
                'Laravel',
                'MySQL',
                'REST APIs',
                'Tailwind CSS',
                'Alpine.js',
                'HTML',
                'CSS',
                'JavaScript',
                'Responsive Design',
                'SEO',
                'Core Web Vitals'
            ] as $technology)
                <span class="rounded-full border border-white/10 px-5 py-3 text-sm text-gray-300">
                    {{ $technology }}
                </span>
            @endforeach
        </div>
    </div>
</section>

{{-- Outcome and reflection --}}
<section class="border-b border-white/10 bg-[#111315]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            Engineering perspective
        </p>

        <h2 class="mt-5 max-w-3xl text-3xl font-semibold text-white">
            Software development must support the operation behind the website.
        </h2>

        <p class="mt-7 max-w-3xl leading-8 text-gray-400">
            This project strengthened my experience working with an
            international business, translating practical requirements
            into web application functionality and maintaining a focus
            on usability, performance and maintainability.
        </p>
    </div>
</section>

{{-- Contact --}}
<section>
    <div class="mx-auto max-w-6xl px-6 py-20">
        <h2 class="text-3xl font-semibold text-white">
            Have a software project that needs engineering?
        </h2>

        <p class="mt-5 text-gray-400">
            Let's discuss the problem and develop a practical solution.
        </p>

        <a href="{{ route('home') }}#contact"
           class="mt-8 inline-flex rounded-full bg-emerald-400 px-7 py-4 font-semibold text-black transition hover:bg-emerald-300">
            Discuss a project
        </a>
    </div>
</section>

@endsection
