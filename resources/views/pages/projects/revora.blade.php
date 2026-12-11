
@extends('layouts.public')

@section('meta_title', 'Revora | AI-Powered Business Intelligence & Automation')
@section('meta_description', 'Revora is an AI-powered business intelligence and continuous-improvement system connecting business data, operational workflows and automation.')

@section('content')

<section class="border-b border-white/10 bg-[#101216]">
    <div class="mx-auto max-w-6xl px-6 py-6">
        <a href="{{ route('home') }}#work"
           class="text-sm text-emerald-400 hover:text-emerald-300">
            ← Back to selected work
        </a>

        <p class="mt-12 text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
            Selected project / AI Systems & Business Intelligence
        </p>

        <h1 class="mt-6 max-w-4xl text-5xl font-semibold leading-tight text-white md:text-7xl">
            Turning business data into actionable decisions.
        </h1>

        <p class="mt-8 max-w-2xl text-lg leading-8 text-gray-400">
            Revora explores how AI, business intelligence and workflow
            automation can help organizations understand performance,
            identify opportunities and continuously improve operations.
        </p>

        <div class="mt-12 grid gap-8 border-t border-white/10 pt-8 sm:grid-cols-3">
            <div>
                <p class="text-sm text-gray-500">Project</p>
                <p class="mt-2 font-medium text-white">Revora (Vumbi AI)</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Role</p>
                <p class="mt-2 font-medium text-white">Founder & Software Developer</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Category</p>
                <p class="mt-2 font-medium text-white">AI & Business Systems</p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-white/10">
    <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 md:grid-cols-2">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
                The problem
            </p>
            <h2 class="mt-5 text-3xl font-semibold text-white">
                Businesses generate data but often struggle to turn it into action.
            </h2>
        </div>

        <div class="leading-8 text-gray-400">
            <p>
                Customer interactions, marketing campaigns, website
                performance, sales activity and operational workflows
                generate information across different systems.
            </p>
            <p class="mt-5">
                Revora is designed around the challenge of connecting
                these information sources and making their insights
                useful for business decisions and operational improvement.
            </p>
        </div>
    </div>
</section>

<section class="border-b border-white/10 bg-[#111315]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            System capabilities
        </p>

        <h2 class="mt-5 max-w-3xl text-3xl font-semibold text-white">
            An integrated approach to business intelligence and automation.
        </h2>

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Business performance intelligence</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Bringing together business indicators such as website
                    traffic, search performance, customer enquiries,
                    marketing activity and conversion data.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">AI-assisted analysis</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Exploring how AI can interpret business information,
                    identify patterns and generate recommendations
                    that support better decisions.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Workflow automation</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Connecting customer communication, lead management
                    and business workflows to reduce repetitive
                    operational work.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Continuous improvement</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Using performance observations and business feedback
                    to identify areas for improvement and support
                    structured follow-up actions.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-white/10">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            Technical architecture
        </p>

        <h2 class="mt-5 text-3xl font-semibold text-white">
            A Laravel-based business intelligence platform.
        </h2>

        <p class="mt-6 max-w-3xl leading-8 text-gray-400">
            The application is built with Laravel and integrates
            business data, application workflows and AI capabilities
            through a modular architecture.
        </p>

        <div class="mt-10 flex flex-wrap gap-3">
            @foreach ([
                'Laravel 13',
                'PHP',
                'MariaDB',
                'Python',
                'Ollama',
                'Large Language Models',
                'Google Analytics 4',
                'Google Search Console',
                'API Integration',
                'Workflow Automation'
            ] as $technology)
                <span class="rounded-full border border-white/10 px-5 py-3 text-sm text-gray-300">
                    {{ $technology }}
                </span>
            @endforeach
        </div>
    </div>
</section>

<section class="border-b border-white/10 bg-[#111315]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            Engineering principles
        </p>

        <h2 class="mt-5 max-w-3xl text-3xl font-semibold text-white">
            AI should contribute to measurable business outcomes.
        </h2>

        <p class="mt-7 max-w-3xl leading-8 text-gray-400">
            The central engineering principle behind Revora is that
            technical sophistication alone is not enough. AI and
            automation should help organizations save time, improve
            processes, understand customers and make better decisions.
        </p>
    </div>
</section>

<section>
    <div class="mx-auto max-w-6xl px-6 py-20">
        <h2 class="text-3xl font-semibold text-white">
            Building intelligent business systems?
        </h2>

        <p class="mt-5 text-gray-400">
            Let's explore how software, data and AI can solve
            operational challenges.
        </p>

        <a href="{{ route('home') }}#contact"
           class="mt-8 inline-flex rounded-full bg-emerald-400 px-7 py-4 font-semibold text-black transition hover:bg-emerald-300">
            Discuss a project
        </a>
    </div>
</section>

@endsection
