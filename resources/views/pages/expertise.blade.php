@extends('layouts.public')
@section('meta_title', 'Technical Expertise | Daniel Mwangi Maina')
@section('meta_description', 'Explore expertise in Laravel, PHP, backend engineering, Python, agentic AI, full-stack development and DevOps.')

@section('content')
<section class="border-b border-white/10">
    <div class="mx-auto max-w-6xl px-6 py-24 lg:py-28">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-400">
            Technical expertise
        </p>

        <h1 class="mt-6 max-w-4xl text-4xl font-semibold leading-tight tracking-tight text-white sm:text-6xl">
            Engineering systems from
            <span class="text-cyan-400">idea to implementation.</span>
        </h1>

        <p class="mt-8 max-w-3xl text-lg leading-8 text-gray-400">
            My technical focus combines backend engineering, AI development
            and product engineering, supported by practical experience
            building, deploying and maintaining software.
        </p>
    </div>
</section>

<section class="mx-auto max-w-6xl px-6 py-24">
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-8">
            <span class="text-sm font-semibold text-cyan-400">01 / Core discipline</span>
            <h2 class="mt-5 text-2xl font-semibold text-white">Backend Engineering</h2>
            <p class="mt-4 leading-7 text-gray-400">
                Developing application backends, business logic, APIs and
                data-driven systems with an emphasis on maintainability,
                security and reliable operation.
            </p>

            <div class="mt-8 flex flex-wrap gap-2">
                @foreach (['PHP', 'Laravel', 'Livewire', 'MySQL', 'REST APIs', 'Authentication', 'Database Design'] as $skill)
                    <span class="rounded-full border border-white/10 px-3 py-2 text-sm text-gray-300">
                        {{ $skill }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-8">
            <span class="text-sm font-semibold text-cyan-400">02 / Core discipline</span>
            <h2 class="mt-5 text-2xl font-semibold text-white">AI Systems Development</h2>
            <p class="mt-4 leading-7 text-gray-400">
                Building AI-powered applications and agentic systems that
                combine model capabilities, tools, structured workflows
                and software engineering controls.
            </p>

            <div class="mt-8 flex flex-wrap gap-2">
                @foreach (['Python', 'smolagents', 'LLM Integration', 'Agentic Workflows', 'Tool Integration', 'AI Automation'] as $skill)
                    <span class="rounded-full border border-white/10 px-3 py-2 text-sm text-gray-300">
                        {{ $skill }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-8 lg:col-span-2">
            <span class="text-sm font-semibold text-cyan-400">03 / Core discipline</span>
            <h2 class="mt-5 text-2xl font-semibold text-white">Product Development</h2>
            <p class="mt-4 max-w-3xl leading-7 text-gray-400">
                Translating business requirements into functional software
                products, from problem analysis and system design to
                implementation, testing and deployment.
            </p>

            <div class="mt-8 flex flex-wrap gap-2">
                @foreach (['Requirements Analysis', 'System Design', 'Full-Stack Development', 'API Integration', 'Testing', 'Business Process Automation'] as $skill)
                    <span class="rounded-full border border-white/10 px-3 py-2 text-sm text-gray-300">
                        {{ $skill }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</section>


<section class="border-y border-white/10 bg-white/[0.02]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-400">
            04 / Core discipline
        </p>

        <h2 class="mt-4 text-3xl font-semibold text-white">
            DevOps & Infrastructure
        </h2>

        <p class="mt-4 max-w-3xl leading-7 text-gray-400">
            Working with development environments, deployment infrastructure
            and tools that support reliable software delivery and maintenance.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            @foreach (['Docker', 'Linux', 'Git & GitHub', 'VPS Deployment', 'Hostinger', 'Redis', 'CI/CD', 'Tailwind CSS', 'Alpine.js', 'React'] as $skill)
                <span class="rounded-full border border-white/10 bg-white/[0.03] px-4 py-2 text-sm text-gray-300">
                    {{ $skill }}
                </span>
            @endforeach
        </div>
    </div>
</section>


<section class="mx-auto max-w-6xl px-6 py-20">
    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-8 sm:p-12">
        <h2 class="text-3xl font-semibold text-white">
            Have an engineering challenge?
        </h2>

        <p class="mt-4 max-w-2xl leading-7 text-gray-400">
            I am interested in remote engineering opportunities and
            collaborations involving backend systems, AI applications
            and software products.
        </p>

        <a href="{{ route('home') }}#contact"
           class="mt-8 inline-flex rounded-full bg-cyan-400 px-6 py-3 text-sm font-semibold text-gray-950 transition hover:bg-cyan-300">
            Get in touch
        </a>
    </div>
</section>
@endsection
