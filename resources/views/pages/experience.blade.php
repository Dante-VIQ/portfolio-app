
@extends('layouts.public')
@section('meta_title', 'Professional Experience | Daniel Mwangi Maina')
@section('meta_description', 'Review Daniel Mwangi Maina’s professional experience, software engineering work and selected technology projects.')

@section('content')
<main class="bg-[#111315] text-white">

    {{-- Hero --}}
    <section class="mx-auto max-w-6xl px-6 pb-20 pt-28">
        <p class="mb-5 text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
            Experience / 04
        </p>

        <h1 class="max-w-4xl text-5xl font-semibold leading-tight tracking-tight md:text-7xl">
            Experience built through
            <span class="text-emerald-400">work and execution.</span>
        </h1>

        <p class="mt-8 max-w-2xl text-lg leading-8 text-gray-400">
            My experience combines software development, business operations,
            customer-facing work and the practical delivery of technology solutions.
        </p>
    </section>

    {{-- Professional experience --}}
    <section class="border-t border-white/10">
        <div class="mx-auto max-w-6xl px-6 py-20">
            <div class="mb-14">
                <p class="text-sm uppercase tracking-widest text-emerald-400">
                    01 / Professional background
                </p>
                <h2 class="mt-4 text-3xl font-semibold md:text-4xl">
                    Professional experience
                </h2>
            </div>

            <div class="space-y-0">

                <article class="grid gap-5 border-t border-white/10 py-10 md:grid-cols-[220px_1fr]">
                    <div>
                        <p class="text-sm text-gray-400">Apr 2025 — Present</p>
                        <p class="mt-2 text-sm text-emerald-400">Current</p>
                    </div>

                    <div>
                        <h3 class="text-2xl font-semibold">Ride Aide</h3>
                        <p class="mt-2 text-gray-400">Web development and product contribution</p>

                        <p class="mt-5 max-w-3xl leading-7 text-gray-400">
                            Contributed to the development of the Ride Aide public website,
                            supporting the company's digital presence and online service experience.
                        </p>
                    </div>
                </article>

                <article class="grid gap-5 border-t border-white/10 py-10 md:grid-cols-[220px_1fr]">
                    <div>
                        <p class="text-sm text-gray-400">2021 — 2022</p>
                    </div>

                    <div>
                        <h3 class="text-2xl font-semibold">Apollo Agriculture</h3>
                        <p class="mt-2 text-gray-400">Sales Officer</p>

                        <p class="mt-5 max-w-3xl leading-7 text-gray-400">
                            Worked in a customer-facing business environment, developing
                            experience in communication, customer engagement and commercial operations.
                        </p>
                    </div>
                </article>

                <article class="grid gap-5 border-t border-white/10 py-10 md:grid-cols-[220px_1fr]">
                    <div>
                        <p class="text-sm text-gray-400">2017 — 2019</p>
                    </div>

                    <div>
                        <h3 class="text-2xl font-semibold">Komaza Forestry</h3>
                        <p class="mt-5 max-w-3xl leading-7 text-gray-400">
                            Professional experience in the forestry sector, contributing
                            to an understanding of operational environments and practical business challenges.
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    {{-- Engineering work --}}
    <section class="border-t border-white/10 bg-[#171a1c]">
        <div class="mx-auto max-w-6xl px-6 py-20">
            <p class="text-sm uppercase tracking-widest text-emerald-400">
                02 / Engineering work
            </p>

            <h2 class="mt-4 text-3xl font-semibold md:text-4xl">
                Building and shipping software
            </h2>

            <p class="mt-6 max-w-2xl leading-8 text-gray-400">
                Alongside professional roles, I develop software products and
                engineering systems that address practical problems.
            </p>

            <div class="mt-12 grid gap-5 md:grid-cols-2">

                <a href="{{ route('projects.minicodeagent') }}"
                   class="group rounded-2xl border border-white/10 bg-white/[0.03] p-8 transition hover:border-emerald-400/50">
                    <p class="text-sm text-emerald-400">AI Engineering</p>
                    <h3 class="mt-4 text-2xl font-semibold">MiniCodeAgent</h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        An AI-assisted software engineering system for repository
                        analysis, code quality assessment and prioritized engineering opportunities.
                    </p>
                    <span class="mt-8 inline-block text-sm text-white group-hover:text-emerald-400">
                        View case study →
                    </span>
                </a>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-8">
                    <p class="text-sm text-emerald-400">Product Engineering</p>
                    <h3 class="mt-4 text-2xl font-semibold">Business and web systems</h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        Development of web applications, business websites,
                        operational workflows and digital products using Laravel,
                        PHP, Livewire and related technologies.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Closing CTA --}}
    <section class="mx-auto max-w-6xl px-6 py-24">
        <p class="text-sm uppercase tracking-widest text-emerald-400">
            03 / Let's work together
        </p>

        <h2 class="mt-5 max-w-3xl text-4xl font-semibold leading-tight md:text-5xl">
            Looking for an engineer who connects technology with real-world outcomes?
        </h2>

        <a href="{{ route('home') }}#contact"
           class="mt-9 inline-flex rounded-full bg-emerald-400 px-7 py-4 font-semibold text-black transition hover:bg-emerald-300">
            Get in touch
        </a>
    </section>

</main>
@endsection
