
@extends('layouts.public')

@section('meta_title', 'About | Daniel Mwangi Maina')
@section('meta_description', 'Learn about Daniel Mwangi Maina, a software engineer focused on practical software systems, backend engineering and AI development.')

@section('content')
<section class="relative overflow-hidden border-b border-white/10">
    <div class="mx-auto max-w-6xl px-6 py-24 lg:py-32">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-400">
            About
        </p>

        <h1 class="mt-6 max-w-4xl text-4xl font-semibold leading-tight tracking-tight text-white sm:text-6xl">
            Engineering with a focus on
            <span class="text-cyan-400">real-world impact.</span>
        </h1>

        <p class="mt-8 max-w-3xl text-lg leading-8 text-gray-400">
            I am a software engineer focused on building practical software
            systems, intelligent applications and technology solutions that
            solve meaningful problems.
        </p>
    </div>
</section>

<section class="mx-auto grid max-w-6xl gap-16 px-6 py-24 lg:grid-cols-2">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-400">
            My approach
        </p>

        <h2 class="mt-4 text-3xl font-semibold text-white">
            Technology should create measurable value.
        </h2>

        <div class="mt-8 space-y-5 leading-8 text-gray-400">
            <p>
                My approach to engineering starts with understanding the
                problem before choosing the technology. I focus on building
                systems that are maintainable, useful and aligned with the
                needs of the people who use them.
            </p>

            <p>
                My experience across software development, business
                development and operational environments has shaped how
                I approach technical challenges: understand the process,
                identify the opportunity and build a practical solution.
            </p>

            <p>
                I am particularly interested in backend engineering,
                AI-powered applications, autonomous agents and systems
                that improve how businesses operate.
            </p>
        </div>
    </div>

    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-400">
            Engineering interests
        </p>

        <div class="mt-6 space-y-4">
            @foreach ([
                ['Backend engineering', 'Building application logic, APIs and reliable data-driven systems.'],
                ['AI systems', 'Developing intelligent applications, agents and automated workflows.'],
                ['Software architecture', 'Designing maintainable systems with clear responsibilities and boundaries.'],
                ['Product engineering', 'Turning business requirements into useful, deployable software.'],
            ] as [$title, $description])
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6">
                    <h3 class="font-semibold text-white">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-7 text-gray-400">{{ $description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="border-y border-white/10 bg-white/[0.02]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-400">
            What I value
        </p>

        <div class="mt-10 grid gap-8 md:grid-cols-3">
            <div>
                <h3 class="text-xl font-semibold text-white">Problem solving</h3>
                <p class="mt-3 leading-7 text-gray-400">
                    Understand the underlying problem and solve the right thing.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-semibold text-white">Technical quality</h3>
                <p class="mt-3 leading-7 text-gray-400">
                    Build systems with attention to reliability, security and maintainability.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-semibold text-white">Business impact</h3>
                <p class="mt-3 leading-7 text-gray-400">
                    Connect engineering decisions to efficiency and measurable outcomes.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-6xl px-6 py-20">
    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-8 sm:p-12">
        <h2 class="text-3xl font-semibold text-white">
            Let's build something meaningful.
        </h2>

        <p class="mt-4 max-w-2xl leading-7 text-gray-400">
            I am open to remote engineering opportunities and collaborations
            involving software development, AI systems and practical
            technology solutions.
        </p>

        <a href="{{ route('home') }}#contact"
           class="mt-8 inline-flex rounded-full bg-cyan-400 px-6 py-3 text-sm font-semibold text-gray-950 transition hover:bg-cyan-300">
            Get in touch
        </a>
    </div>
</section>
@endsection
