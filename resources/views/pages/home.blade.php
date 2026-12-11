@extends('layouts.public')

@section('meta_title', 'Daniel Mwangi Maina | Software Engineer & AI Systems Developer')
@section('meta_description', 'Explore the engineering portfolio of Daniel Mwangi Maina, a software engineer building Laravel applications, backend systems and AI-powered solutions.')

@section('content')

    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -right-40 -top-20 h-[550px] w-[550px] rounded-full bg-lime-400/5 blur-3xl">
        </div>

        <div
            class="relative mx-auto grid max-w-7xl gap-16 px-6 py-28 lg:grid-cols-[1.3fr_0.7fr] lg:items-center lg:px-10 lg:py-16">
            <div>
                <div class="mb-8 flex items-center gap-3 text-sm text-lime-300">
                    <span class="h-2 w-2 rounded-full bg-lime-400"></span>
                    Software Engineering · AI Systems · Backend Development
                </div>

                <h1 class="max-w-4xl text-5xl font-semibold leading-[1.08] tracking-tight sm:text-6xl lg:text-7xl">
                    I build software that
                    <span class="text-lime-300">solves real problems.</span>
                </h1>

                <p class="mt-8 max-w-2xl text-lg leading-8 text-gray-400">
                    I'm Daniel Mwangi, a software engineer focused on backend systems,
                    practical applications
                    <meta name="description"
                        content="Daniel Mwangi — Software Engineer building practical software systems, backend applications and AI-powered solutions.">
                    and AI-powered solutions. I turn complex
                    requirements into useful, maintainable technology.
                </p>

                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="#work"
                        class="rounded-full bg-lime-400 px-7 py-3.5 text-sm font-semibold text-[#101216] transition hover:bg-lime-300">
                        Explore my work
                    </a>
                    <a href="#contact"
                        class="rounded-full border border-white/20 px-7 py-3.5 text-sm font-semibold transition hover:border-white/50">
                        Discuss a project
                    </a>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-8">
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-500">Engineering focus</p>

                <div class="mt-8 space-y-7">
                    <div>
                        <p class="text-2xl font-semibold">01 <span class="ml-3 text-lg">Backend Engineering</span></p>
                        <p class="mt-2 pl-12 text-sm leading-6 text-gray-500">Reliable applications, APIs, data and business
                            workflows.</p>
                    </div>

                    <div>
                        <p class="text-2xl font-semibold">02 <span class="ml-3 text-lg">AI Systems</span></p>
                        <p class="mt-2 pl-12 text-sm leading-6 text-gray-500">Agentic workflows, automation and applied AI
                            engineering.</p>
                    </div>

                    <div>
                        <p class="text-2xl font-semibold">03 <span class="ml-3 text-lg">Product Development</span></p>
                        <p class="mt-2 pl-12 text-sm leading-6 text-gray-500">Turning business requirements into deployed
                            software.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="work" class="border-t border-white/10 bg-[#15181d]">
        <div class="mx-auto max-w-7xl px-6 py-10 lg:px-10">
            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">Selected work</p>
                    <h2 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">Engineering in practice.</h2>
                </div>
                <p class="max-w-md leading-7 text-gray-400">
                    A selection of software and AI projects, showing how I approach
                    problems, architecture and implementation.
                </p>
            </div>

            <div class="mt-14 grid gap-5 md:grid-cols-2">

                <article
                    class="rounded-2xl border border-white/10 bg-white/[0.025] p-8 transition hover:border-lime-400/40">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-xs uppercase tracking-widest text-lime-300">AI Engineering</span>
                        <span class="text-xs text-gray-500">In development</span>
                    </div>
                    <h3 class="mt-8 text-2xl font-semibold">
                        <a href="{{ route('projects.minicodeagent') }}" class="transition hover:text-lime-300">
                            MiniCodeAgent →
                        </a>
                    </h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        An AI-assisted software engineering agent designed to inspect
                        codebases, identify engineering issues and produce structured
                        assessments to support development decisions.
                    </p>
                    <p class="mt-8 text-sm text-gray-500">Python · smolagents · Static Analysis · SQLite</p>
                    <a href="{{ route('projects.minicodeagent') }}"
                        class="mt-6 inline-block text-sm font-medium text-lime-300 hover:text-lime-200">
                        Explore case study →
                    </a>
                </article>

                <article
                    class="rounded-2xl border border-white/10 bg-white/[0.025] p-8 transition hover:border-lime-400/40">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-xs uppercase tracking-widest text-lime-300">Web Engineering</span>
                        <span class="text-xs text-gray-500">Delivered work</span>
                    </div>
                    <h3 class="mt-8 text-2xl font-semibold">
                        <a href="{{ route('projects.ride-aide') }}" class="transition hover:text-lime-300">
                            Ride Aide →
                        </a>
                    </h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        Public-facing website development for a ride assistance business,
                        focused on presenting its services and creating a clear online
                        presence.
                    </p>
                    <p class="mt-8 text-sm text-gray-500">Laravel · PHP · Web Development</p>
                    <a href="{{ route('projects.ride-aide') }}"
                        class="mt-6 inline-block text-sm font-medium text-lime-300 hover:text-lime-200">
                        Explore case study →
                    </a>
                </article>


                <article
                    class="rounded-2xl border border-white/10 bg-white/[0.025] p-8 transition hover:border-lime-400/40">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-xs uppercase tracking-widest text-lime-300">Business & Product Development</span>
                        <span class="text-xs text-gray-500">Founder project</span>
                    </div>

                    <h3 class="mt-8 text-2xl font-semibold">
                        <a href="{{ route('projects.vumbi-ventures') }}" class="transition hover:text-lime-300">
                            Vumbi Ventures →
                        </a>
                    </h3>

                    <p class="mt-4 leading-7 text-gray-400">
                        Building a travel business focused on discovering overlooked destinations,
                        developing travel experiences and connecting customers with local
                        tourism opportunities.
                    </p>

                    <p class="mt-8 text-sm text-gray-500">Business Development · Travel Technology · Digital Strategy</p>

                    <a href="{{ route('projects.vumbi-ventures') }}"
                        class="mt-6 inline-block text-sm font-medium text-lime-300 hover:text-lime-200">
                        Explore case study →
                    </a>
                </article>


                <article
                    class="rounded-2xl border border-white/10 bg-white/[0.025] p-8 transition hover:border-lime-400/40">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-xs uppercase tracking-widest text-lime-300">Full-Stack Development</span>
                        <span class="text-xs text-gray-500">Delivered work</span>
                    </div>

                    <h3 class="mt-8 text-2xl font-semibold">
                        <a href="{{ route('projects.amazing-palace') }}" class="transition hover:text-lime-300">
                            Amazing Palace →
                        </a>
                    </h3>

                    <p class="mt-4 leading-7 text-gray-400">
                        A complete website developed from scratch for an adult family home,
                        featuring facility information, user accounts, online tour booking
                        and visitor enquiries.
                    </p>

                    <p class="mt-8 text-sm text-gray-500">Full-Stack Development · User Accounts · Booking Systems</p>

                    <a href="{{ route('projects.amazing-palace') }}"
                        class="mt-6 inline-block text-sm font-medium text-lime-300 hover:text-lime-200">
                        Explore case study →
                    </a>
                </article>


                <article
                    class="rounded-2xl border border-white/10 bg-white/[0.025] p-8 transition hover:border-lime-400/40">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-xs uppercase tracking-widest text-lime-300">Full-Stack Development</span>
                        <span class="text-xs text-gray-500">Delivered work</span>
                    </div>

                    <h3 class="mt-8 text-2xl font-semibold">
                        <a href="{{ route('projects.gb-handyman') }}" class="transition hover:text-lime-300">
                            GB Handyman LLC →
                        </a>
                    </h3>

                    <p class="mt-4 leading-7 text-gray-400">
                        A complete website developed from scratch for a home services business,
                        featuring service listings, customer accounts, online booking,
                        estimate requests and a project gallery.
                    </p>

                    <p class="mt-8 text-sm text-gray-500">Full-Stack Development · Customer Accounts · Booking Systems</p>

                    <a href="{{ route('projects.gb-handyman') }}"
                        class="mt-6 inline-block text-sm font-medium text-lime-300 hover:text-lime-200">
                        Explore case study →
                    </a>
                </article>

                <article
                    class="rounded-2xl border border-white/10 bg-white/[0.025] p-8 transition hover:border-lime-400/40">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-xs uppercase tracking-widest text-lime-300">AI & Automation</span>
                        <span class="text-xs text-gray-500">Development</span>
                    </div>
                    <h3 class="mt-8 text-2xl font-semibold">
                        <a href="{{ route('projects.revora') }}" class="transition hover:text-lime-300">
                            Revora →
                        </a>
                    </h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        An AI-enabled marketing and operations platform exploring
                        content workflows, channel performance, lead management
                        and business intelligence.
                    </p>
                    <p class="mt-8 text-sm text-gray-500">Laravel · AI Integration · Analytics</p>
                    <a href="{{ route('projects.revora') }}"
                        class="mt-6 inline-block text-sm font-medium text-lime-300 hover:text-lime-200">
                        Explore case study →
                    </a>
                </article>

            </div>
        </div>
    </section>

    <section id="expertise" class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-6 py-24 lg:px-10">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">Capabilities</p>
            <h2 class="mt-4 max-w-3xl text-4xl font-semibold tracking-tight sm:text-5xl">
                From business requirements to working systems.
            </h2>

            <div class="mt-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <h3 class="text-lg font-semibold">Application Engineering</h3>
                    <p class="mt-3 leading-7 text-gray-400">Backend development, web applications, APIs, databases and
                        system integration.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">AI & Intelligent Automation</h3>
                    <p class="mt-3 leading-7 text-gray-400">AI integrations, agentic systems, workflow automation and
                        software intelligence.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">Business Technology</h3>
                    <p class="mt-3 leading-7 text-gray-400">Technical problem-solving, process improvement and translating
                        operational needs into software.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="border-t border-white/10 bg-[#15181d]">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-24 lg:grid-cols-2 lg:px-10">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-lime-300">About</p>
                <h2 class="mt-4 text-4xl font-semibold tracking-tight">Engineering with a business perspective.</h2>
            </div>

            <div class="space-y-5 text-lg leading-8 text-gray-400">
                <p>
                    I approach software development as a problem-solving discipline.
                    Understanding the problem, the people affected and the desired
                    outcome matters as much as the technology used to build the solution.
                </p>
                <p>
                    My work brings together software engineering, business operations
                    and applied AI. I am particularly interested in building systems
                    that make processes more effective and create measurable value.
                </p>
            </div>
        </div>
    </section>


    <section id="recruiters" class="border-t border-white/10 bg-[#111315]">
        <div class="mx-auto max-w-6xl px-6 py-20">
            <div class="max-w-3xl">
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
                    For recruiters and hiring teams
                </p>

                <h2 class="mt-5 text-4xl font-semibold leading-tight md:text-5xl">
                    Let's build something meaningful together.
                </h2>

                <p class="mt-6 leading-8 text-gray-400">
                    I am open to remote opportunities in software engineering,
                    backend development, full-stack engineering and AI systems development.
                    Download my CV for an overview of my experience and technical capabilities.
                </p>

                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="{{ asset('downloads/Daniel_Mwangi_Maina_Software_Engineer_CV.pdf') }}" download
                        class="rounded-full bg-emerald-400 px-7 py-4 font-semibold text-black transition hover:bg-emerald-300">
                        Download CV (PDF)
                    </a>

                    <a href="{{ asset('downloads/Daniel_Mwangi_Maina_Software_Engineer_CV.docx') }}" download
                        class="rounded-full border border-white/20 px-7 py-4 font-semibold text-white transition hover:border-emerald-400">
                        Editable CV (Word)
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section id="contact" class="border-t border-white/10 bg-[#171a1c]">
        <div class="mx-auto grid max-w-6xl gap-16 px-6 py-24 lg:grid-cols-2">

            <div>
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
                    Let's talk
                </p>

                <h2 class="mt-6 max-w-xl text-4xl font-semibold leading-tight md:text-5xl">
                    Have a problem worth solving?
                </h2>

                <p class="mt-6 max-w-lg leading-8 text-gray-400">
                    Whether you're building a product, improving an existing system,
                    exploring AI integration or looking for an engineer to join your
                    team, I'd like to hear about it.
                </p>

                <div class="mt-12 space-y-7">
                    <div>
                        <p class="text-sm text-gray-500">Professional focus</p>
                        <p class="mt-2 text-white">
                            Software Engineering · AI Systems · Product Development
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Based in</p>
                        <p class="mt-2 text-white">Kenya · Available for remote opportunities</p>
                    </div>
                </div>
            </div>

            <div>
                @if (session('contact_success'))
                    <div class="mb-6 rounded-xl border border-emerald-400/30 bg-emerald-400/10 p-5 text-emerald-300">
                        {{ session('contact_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-400/30 bg-red-400/10 p-5 text-red-300">
                        Please review the highlighted fields and try again.
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="hidden" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div>
                        <label for="name" class="mb-2 block text-sm text-gray-300">Your name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120"
                            autocomplete="name"
                            class="w-full rounded-xl border border-white/10 bg-[#111315] px-4 py-4 text-white outline-none transition focus:border-emerald-400">
                        @error('name')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm text-gray-300">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255"
                            autocomplete="email"
                            class="w-full rounded-xl border border-white/10 bg-[#111315] px-4 py-4 text-white outline-none transition focus:border-emerald-400">
                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="enquiry_type" class="mb-2 block text-sm text-gray-300">What is this about?</label>
                        <select id="enquiry_type" name="enquiry_type" required
                            class="w-full rounded-xl border border-white/10 bg-[#111315] px-4 py-4 text-white outline-none transition focus:border-emerald-400">
                            <option value="">Select an enquiry type</option>
                            <option value="employment" @selected(old('enquiry_type') === 'employment')>Employment opportunity
                            </option>
                            <option value="project" @selected(old('enquiry_type') === 'project')>Software development project
                            </option>
                            <option value="consultation" @selected(old('enquiry_type') === 'consultation')>Technical
                                consultation</option>
                            <option value="other" @selected(old('enquiry_type') === 'other')>Other</option>
                        </select>
                        @error('enquiry_type')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="subject" class="mb-2 block text-sm text-gray-300">Subject</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required maxlength="180"
                            class="w-full rounded-xl border border-white/10 bg-[#111315] px-4 py-4 text-white outline-none transition focus:border-emerald-400">
                        @error('subject')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="mb-2 block text-sm text-gray-300">Tell me more</label>
                        <textarea id="message" name="message" rows="6" required minlength="20" maxlength="5000"
                            placeholder="Describe the opportunity, project or problem..."
                            class="w-full rounded-xl border border-white/10 bg-[#111315] px-4 py-4 text-white outline-none transition focus:border-emerald-400">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full rounded-full bg-emerald-400 px-7 py-4 font-semibold text-black transition hover:bg-emerald-300">
                        Send enquiry
                    </button>
                </form>
            </div>

        </div>
    </section>

@endsection