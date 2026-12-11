@extends('layouts.public')
@section('meta_title', 'MiniCodeAgent | AI-Powered Repository Engineering')
@section('meta_description', 'Explore MiniCodeAgent, a Python-based AI engineering agent for repository analysis, static code assessment and prioritized engineering recommendations.')

@section('content')

    <section class="border-b border-white/10">
        <div class="mx-auto max-w-7xl px-6 py-4 lg:px-10 lg:py-10">

            <a href="{{ route('home') }}#work" class="text-sm text-gray-500 transition hover:text-lime-300">
                ← Back to selected work
            </a>

            <div class="mt-12 flex flex-wrap items-center gap-3">
                <span
                    class="rounded-full border border-lime-400/30 bg-lime-400/10 px-4 py-1.5 text-xs font-medium text-lime-300">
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
                    03 / Engineering implementation
                </p>

                <h2 class="mt-4 text-3xl font-semibold tracking-tight">
                    Engineering beyond automated code scanning.
                </h2>

                <p class="mt-6 leading-7 text-gray-500">
                    The focus is not simply identifying code issues.
                    It is building the infrastructure needed to track,
                    understand and prioritize engineering work over time.
                </p>
            </aside>

            <div class="space-y-12">

                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h3 class="text-xl font-semibold">
                            01. Stable finding identity
                        </h3>
                        <span class="rounded-full border border-lime-400/20 px-3 py-1 text-xs text-lime-300">
                            SHA-256
                        </span>
                    </div>

                    <p class="mt-4 leading-7 text-gray-400">
                        Static-analysis findings need consistent identities
                        across repeated scans. Relying on file line numbers
                        can cause the same issue to appear as a different
                        finding when code is moved or modified.
                    </p>

                    <p class="mt-3 leading-7 text-gray-400">
                        MiniCodeAgent uses SHA-256-based finding fingerprints
                        to maintain finding identity across changes such as
                        line-number shifts. This provides a foundation for
                        comparing findings between repository scans.
                    </p>
                </div>

                <div class="border-t border-white/10 pt-10">
                    <h3 class="text-xl font-semibold">
                        02. Finding lifecycle management
                    </h3>

                    <p class="mt-4 leading-7 text-gray-400">
                        Rather than treating every scan as an independent
                        report, the system reconciles findings against
                        previous scan records.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ([
                                'New',
                                'Persistent',
                                'Not observed',
                                'Unverified',
                                'Baseline missing'
                            ] as $status)
                            <span class="rounded-lg border border-white/10 bg-white/[0.025] px-3 py-2 text-sm text-gray-300">
                                {{ $status }}
                            </span>
                        @endforeach
                    </div>

                    <p class="mt-4 leading-7 text-gray-400">
                        These lifecycle states help distinguish newly detected
                        issues, recurring findings, findings absent from a
                        subsequent scan and cases where verification is incomplete.
                    </p>
                </div>

                <div class="border-t border-white/10 pt-10">
                    <h3 class="text-xl font-semibold">
                        03. Reliable scan persistence
                    </h3>

                    <p class="mt-4 leading-7 text-gray-400">
                        Repository analysis needs reliable execution records,
                        particularly when scans are interrupted or overlap.
                    </p>

                    <p class="mt-3 leading-7 text-gray-400">
                        MiniCodeAgent uses SQLite with Write-Ahead Logging
                        (WAL), scan locking and heartbeat tracking.
                        Scan reconciliation helps identify incomplete or
                        interrupted execution records instead of treating
                        every recorded scan as successfully completed.
                    </p>
                </div>

                <div class="border-t border-white/10 pt-10">
                    <h3 class="text-xl font-semibold">
                        04. Repository relationship analysis
                    </h3>

                    <p class="mt-4 leading-7 text-gray-400">
                        Individual findings do not always reveal the structural
                        context of a software system.
                    </p>

                    <p class="mt-3 leading-7 text-gray-400">
                        The repository analysis model represents relationships
                        including imports, inheritance, interfaces and traits.
                        This creates a structural graph that can support
                        deeper understanding of dependencies between code elements.
                    </p>
                </div>

                <div class="border-t border-white/10 pt-10">
                    <h3 class="text-xl font-semibold">
                        05. Governed dependency decisions
                    </h3>

                    <p class="mt-4 leading-7 text-gray-400">
                        Dependency changes can introduce compatibility,
                        maintenance and security implications.
                    </p>

                    <p class="mt-3 leading-7 text-gray-400">
                        MiniCodeAgent models dependency reviews as explicit
                        decisions, distinguishing proposed changes from
                        approved and rejected decisions. Review events retain
                        reviewer information, timestamps and optional comments.
                    </p>
                </div>

                <div class="border-t border-white/10 pt-10">
                    <h3 class="text-xl font-semibold">
                        06. Engineering assessment and prioritization
                    </h3>

                    <p class="mt-4 leading-7 text-gray-400">
                        Analysis results need to become actionable engineering
                        information rather than an unstructured collection
                        of warnings.
                    </p>

                    <p class="mt-3 leading-7 text-gray-400">
                        The assessment model organizes engineering opportunities,
                        estimated effort and proposed execution waves to help
                        structure subsequent development work.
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

            <div class="mt-6 max-w-4xl space-y-5 leading-8 text-gray-400">
                <p>
                    MiniCodeAgent is organized into distinct subsystems with
                    defined responsibilities. Repository analysis handles codebase
                    discovery and inspection, while scan persistence maintains
                    analysis records and finding history. The engineering assessment
                    layer turns this information into structured recommendations
                    that can support development planning.
                </p>

                <p>
                    The project also contains a separate agent-assisted repair
                    workflow. This workflow provides an execution path for working
                    with repository files and applying code changes. It is distinct
                    from repository analysis: running an analysis does not
                    automatically mean that code modifications are performed.
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2">
                <div class="rounded-2xl border border-lime-400/20 bg-lime-400/[0.04] p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-lime-300">
                        Workflow 01
                    </p>
                    <h3 class="mt-3 text-xl font-semibold text-white">
                        Repository analysis
                    </h3>
                    <p class="mt-3 text-sm leading-7 text-gray-400">
                        Repository discovery, static analysis, finding normalization,
                        scan persistence, lifecycle reconciliation and engineering
                        assessment.
                    </p>
                </div>

                <div class="rounded-2xl border border-cyan-400/20 bg-cyan-400/[0.04] p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300">
                        Workflow 02
                    </p>
                    <h3 class="mt-3 text-xl font-semibold text-white">
                        Agent-assisted repair
                    </h3>
                    <p class="mt-3 text-sm leading-7 text-gray-400">
                        An independent agent workflow for repository interaction,
                        code investigation and controlled file modifications.
                    </p>
                </div>
            </div>

            <div class="mt-12">
                @include('partials.minicodeagent-architecture')
            </div>

            <p class="mt-5 text-sm text-gray-500">
                Architecture map generated using GitDiagram. Select individual
                components to explore their corresponding source files.
            </p>

        </div>
    </section>

<div class="mt-8 rounded-2xl border border-white/10 bg-white/[0.03] p-8">
    <p class="text-xs font-semibold uppercase tracking-widest text-lime-400">
        Engineering assessment
    </p>

    <h3 class="mt-4 text-2xl font-semibold text-white">
        From repository findings to engineering priorities.
    </h3>

    <p class="mt-4 max-w-3xl leading-8 text-gray-400">
        MiniCodeAgent consolidates repository analysis into a structured
        engineering assessment. Instead of presenting isolated findings,
        it identifies improvement opportunities, estimates implementation
        effort and organizes recommended work into execution waves.
    </p>

    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-white/10 p-5">
            <h4 class="font-semibold text-white">Opportunities</h4>
            <p class="mt-2 text-sm leading-6 text-gray-400">
                Identifies areas where engineering improvements may
                strengthen code quality, maintainability and reliability.
            </p>
        </div>

        <div class="rounded-xl border border-white/10 p-5">
            <h4 class="font-semibold text-white">Effort estimates</h4>
            <p class="mt-2 text-sm leading-6 text-gray-400">
                Organizes improvement work with estimated implementation
                effort to support planning.
            </p>
        </div>

        <div class="rounded-xl border border-white/10 p-5">
            <h4 class="font-semibold text-white">Execution waves</h4>
            <p class="mt-2 text-sm leading-6 text-gray-400">
                Groups recommendations into structured stages rather
                than treating every finding as an isolated task.
            </p>
        </div>
    </div>

    <p class="mt-6 text-sm text-gray-500">
        A verified assessment report and supporting evidence will be
        published separately.
    </p>
</div>

    <section>
        <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:px-10">

            <aside>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
                    05 / Technology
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

    {{-- 06 / Testing & validation --}}
<section class="border-t border-white/10 py-20">
    <div class="grid gap-10 md:grid-cols-12">
        <div class="md:col-span-4">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-lime-400">
                06 / Testing & validation
            </p>
            <h2 class="mt-4 text-3xl font-semibold text-white">
                Verified through automated tests.
            </h2>
        </div>

        <div class="md:col-span-8">
            <p class="max-w-3xl leading-8 text-gray-400">
                MiniCodeAgent has an automated test suite covering its
                implemented functionality. The full test suite was
                executed using pytest to verify the current codebase.
            </p>

            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6">
                    <p class="text-4xl font-semibold text-white">343</p>
                    <p class="mt-2 text-sm text-gray-400">Tests passed</p>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6">
                    <p class="text-4xl font-semibold text-white">39.64s</p>
                    <p class="mt-2 text-sm text-gray-400">Execution time</p>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6">
                    <p class="text-4xl font-semibold text-white">100%</p>
                    <p class="mt-2 text-sm text-gray-400">Suite completed</p>
                </div>
            </div>

            <div class="mt-6 rounded-xl border border-white/10 bg-white/[0.02] p-5">
                <p class="text-xs font-semibold uppercase tracking-widest text-gray-500">
                    Verification command
                </p>
                <code class="mt-3 block break-all text-sm text-lime-300">
                    .venv/bin/python -m pytest -q
                </code>
                <p class="mt-3 text-sm text-gray-500">
                    Result: 343 passed in 39.64s
                </p>
            </div>
        </div>
    </div>
</section>

    <section class="border-y border-white/10 bg-[#15181d]">
        <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:px-10">

            <aside>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">
                    07 / Current status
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