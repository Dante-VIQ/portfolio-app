
@extends('layouts.public')
@section('meta_title', 'MiniCodeAgent | AI-Powered Repository Engineering')
@section('meta_description', 'Explore MiniCodeAgent, a Python-based AI engineering agent for repository analysis, static code assessment and prioritized engineering recommendations.')

@section('content')

<section class="border-b border-white/10">
    <div class="mx-auto max-w-7xl px-6 py-4 lg:px-10 lg:py-10">

        <a href="{{ route('home') }}#work"
           class="text-sm text-gray-500 transition hover:text-lime-300">
            ← Back to selected work
        </a>

        <div class="mt-12 flex flex-wrap items-center gap-3">
            <span class="rounded-full border border-lime-400/30 bg-lime-400/10 px-4 py-1.5 text-xs font-medium text-lime-300">
                AI Engineering
            </span>
            <span class="rounded-full border border-white/10 px-4 py-1.5 text-xs text-gray-400">
                Python
            </span>
            <span class="rounded-full border border-white/10 px-4 py-1.5 text-xs text-gray-400">
                In development
            </span>
        </div>

        <h1 class="mt-8 max-w-5xl text-5xl font-semibold leading-tight tracking-tight sm:text-6xl lg:text-7xl">
            MiniCode<span class="text-lime-300">Agent</span>
        </h1>

        <p class="mt-8 max-w-3xl text-xl leading-9 text-gray-400">
            Exploring how AI agents can understand software repositories,
            identify engineering risks and opportunities, and produce
            structured assessments that support better development decisions.
        </p>

        <div class="mt-12 grid gap-8 border-t border-white/10 pt-8 sm:grid-cols-3">
            <div>
                <p class="text-xs uppercase tracking-widest text-gray-500">Project type</p>
                <p class="mt-2 font-medium">Independent AI engineering project</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-widest text-gray-500">Primary language</p>
                <p class="mt-2 font-medium">Python</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-widest text-gray-500">My role</p>
                <p class="mt-2 font-medium">Design and implementation</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#15181d]">
    <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:px-10">

        <aside>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
                01 / The problem
            </p>
            <h2 class="mt-4 text-3xl font-semibold tracking-tight">
                Understanding a codebase is only the beginning.
            </h2>
        </aside>

        <div class="space-y-6 text-lg leading-8 text-gray-400">
            <p>
                Software repositories contain more than source code. They contain
                dependencies, relationships between components, security concerns,
                technical debt and opportunities for improvement.
            </p>

            <p>
                Reviewing these elements manually can be time-consuming.
                Individual tools can identify particular issues, but developers
                still need to interpret findings, understand their context and
                decide what should be addressed first.
            </p>

            <p>
                MiniCodeAgent explores an AI-assisted approach to repository
                analysis that combines automated engineering tools with
                structured reasoning and persistent assessment records.
            </p>
        </div>
    </div>
</section>

<section>
    <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:px-10">

        <aside>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
                02 / The approach
            </p>
            <h2 class="mt-4 text-3xl font-semibold tracking-tight">
                From repository discovery to engineering assessment.
            </h2>
        </aside>

        <div>
            <p class="text-lg leading-8 text-gray-400">
                The system is designed around a sequence of engineering activities:
                discover the repository, inspect its structure, run analysis tools,
                normalize findings and produce an assessment that can inform
                subsequent development work.
            </p>

            <div class="mt-10 space-y-4">
                <div class="rounded-xl border border-white/10 bg-white/[0.025] p-6">
                    <p class="text-xs uppercase tracking-widest text-lime-300">Step 01</p>
                    <h3 class="mt-2 text-lg font-semibold">Repository discovery</h3>
                    <p class="mt-2 leading-7 text-gray-400">
                        Inspect the codebase and establish the context needed
                        for subsequent analysis.
                    </p>
                </div>

                <div class="rounded-xl border border-white/10 bg-white/[0.025] p-6">
                    <p class="text-xs uppercase tracking-widest text-lime-300">Step 02</p>
                    <h3 class="mt-2 text-lg font-semibold">Static analysis</h3>
                    <p class="mt-2 leading-7 text-gray-400">
                        Integrate tools including Semgrep and PHPStan to identify
                        code-level issues and engineering concerns.
                    </p>
                </div>

                <div class="rounded-xl border border-white/10 bg-white/[0.025] p-6">
                    <p class="text-xs uppercase tracking-widest text-lime-300">Step 03</p>
                    <h3 class="mt-2 text-lg font-semibold">Finding normalization</h3>
                    <p class="mt-2 leading-7 text-gray-400">
                        Use SHA-256-based finding fingerprints to maintain
                        finding identity across changes such as line-number shifts.
                    </p>
                </div>

                <div class="rounded-xl border border-white/10 bg-white/[0.025] p-6">
                    <p class="text-xs uppercase tracking-widest text-lime-300">Step 04</p>
                    <h3 class="mt-2 text-lg font-semibold">Persistent assessment</h3>
                    <p class="mt-2 leading-7 text-gray-400">
                        Store scan information in SQLite using WAL mode and
                        track the state of findings between scans.
                    </p>
                </div>

                <div class="rounded-xl border border-white/10 bg-white/[0.025] p-6">
                    <p class="text-xs uppercase tracking-widest text-lime-300">Step 05</p>
                    <h3 class="mt-2 text-lg font-semibold">Engineering prioritization</h3>
                    <p class="mt-2 leading-7 text-gray-400">
                        Produce structured engineering assessments with
                        opportunities, effort estimates, priorities and
                        proposed execution waves.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="border-y border-white/10 bg-[#15181d]">
    <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:px-10">

        <aside>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
                03 / Engineering
            </p>
            <h2 class="mt-4 text-3xl font-semibold tracking-tight">
                Beyond a simple AI wrapper.
            </h2>
        </aside>

        <div class="space-y-10">
            <div>
                <h3 class="text-xl font-semibold">Finding lifecycle management</h3>
                <p class="mt-3 leading-7 text-gray-400">
                    Findings are tracked across scans using lifecycle states:
                    new, persistent, not observed, unverified and baseline missing.
                    This provides a more useful picture than treating every scan
                    as an isolated report.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-semibold">Scan reliability</h3>
                <p class="mt-3 leading-7 text-gray-400">
                    Scan locking, heartbeat tracking and reconciliation are
                    implemented to help manage scan execution and incomplete
                    or interrupted scan records.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-semibold">Code relationship analysis</h3>
                <p class="mt-3 leading-7 text-gray-400">
                    The analysis model includes graph relationships for imports,
                    inheritance, interfaces and traits, providing structural
                    context beyond individual findings.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-semibold">Controlled dependency decisions</h3>
                <p class="mt-3 leading-7 text-gray-400">
                    Dependency review events distinguish proposed changes from
                    approved or rejected decisions, supporting a governed
                    approach to dependency management.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="border-y border-white/10 bg-[#15181d]">
    <div class="mx-auto max-w-7xl px-6 py-20 lg:px-10">

        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
            04 / System architecture
        </p>

        <h2 class="mt-4 max-w-3xl text-3xl font-semibold tracking-tight sm:text-4xl">
            A modular architecture for software engineering intelligence.
        </h2>

        <p class="mt-6 max-w-3xl leading-8 text-gray-400">
            MiniCodeAgent separates repository analysis, scan persistence,
            engineering assessment and agent-assisted repair into distinct
            functional domains. These components work together to support
            repository understanding, finding management and engineering
            decision-making.
        </p>

        <div class="mt-12">
            @include('partials.minicodeagent-architecture')
        </div>

        <p class="mt-5 text-sm text-gray-500">
            Architecture map generated using GitDiagram. Select individual
            components to explore their corresponding source files.
        </p>

    </div>
</section>

<section class="border-t border-white/10 py-20">
    <div class="mx-auto max-w-6xl px-6">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-400">
                Engineering assessment
            </p>

            <h2 class="mt-4 text-3xl font-semibold text-white">
                Evidence-driven engineering insights
            </h2>

            <p class="mt-5 leading-8 text-gray-400">
                MiniCodeAgent is being evaluated against its own engineering
                assessment framework. The report will document repository
                health, architecture, code quality, security coverage and
                prioritized engineering opportunities.
            </p>

            <div class="mt-8 rounded-2xl border border-dashed border-white/20 bg-white/[0.03] p-8">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-400">
                    Report in preparation
                </span>

                <h3 class="mt-3 text-xl font-semibold text-white">
                    Engineering assessment report
                </h3>

                <p class="mt-3 text-sm leading-7 text-gray-400">
                    A verified assessment will be published here after
                    completing the analysis and validating its results.
                </p>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:px-10">

        <aside>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
                04 / Technology
            </p>
            <h2 class="mt-4 text-3xl font-semibold tracking-tight">
                Tools and technologies.
            </h2>
        </aside>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
                ['Python', 'Core application language'],
                ['smolagents', 'Agent orchestration'],
                ['LiteLLM', 'Model integration layer'],
                ['Groq', 'Model inference provider'],
                ['Semgrep', 'Static code analysis'],
                ['PHPStan', 'PHP static analysis'],
                ['SQLite', 'Persistent scan storage'],
                ['Docker', 'Containerized execution environment']
            ] as [$name, $description])
                <div class="rounded-xl border border-white/10 p-5">
                    <h3 class="font-semibold">{{ $name }}</h3>
                    <p class="mt-2 text-sm text-gray-500">{{ $description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="border-y border-white/10 bg-[#15181d]">
    <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:px-10">

        <aside>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
                05 / Current status
            </p>
            <h2 class="mt-4 text-3xl font-semibold tracking-tight">
                An evolving engineering project.
            </h2>
        </aside>

        <div>
            <p class="text-lg leading-8 text-gray-400">
                MiniCodeAgent is actively being developed. The current implementation
                includes repository analysis, static-analysis integration,
                finding fingerprints, persistent scan records, finding
                reconciliation, engineering assessments and code relationship
                analysis.
            </p>

            <p class="mt-6 leading-7 text-gray-400">
                The broader direction is to evolve the system towards a governed
                software engineering agent that can support the software lifecycle
                from requirements and feasibility through implementation,
                testing, security review and continuous improvement.
            </p>

            <p class="mt-6 text-sm text-gray-500">
                The broader lifecycle capabilities represent the project vision,
                not a claim that every stage is already implemented.
            </p>
        </div>
    </div>
</section>

<section>
    <div class="mx-auto max-w-7xl px-6 py-24 text-center lg:px-10">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
            More about my work
        </p>

        <h2 class="mt-5 text-4xl font-semibold tracking-tight sm:text-5xl">
            Interested in practical AI engineering?
        </h2>

        <p class="mx-auto mt-6 max-w-xl leading-7 text-gray-400">
            I'm interested in engineering opportunities and collaborations
            involving AI systems, backend development and intelligent automation.
        </p>

        <a href="{{ route('home') }}#contact"
           class="mt-9 inline-flex rounded-full bg-lime-400 px-7 py-3.5 text-sm font-semibold text-[#101216] transition hover:bg-lime-300">
            Get in touch
        </a>
    </div>
</section>

@endsection
