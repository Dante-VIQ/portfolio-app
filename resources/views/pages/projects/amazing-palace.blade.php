@extends('layouts.public')

@section('meta_title', 'Amazing Palace | Full-Stack Website Development')
@section('meta_description', 'A full-stack website developed from scratch for Amazing Palace Adult Family Home, featuring facility information, user accounts and online tour booking.')

@section('content')

    <section class="border-b border-white/10 bg-[#111315]">
        <div class="mx-auto max-w-6xl px-6 py-14">
            <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
                Client Project · Full-Stack Development
            </p>

            <h1 class="mt-6 max-w-4xl text-4xl font-semibold leading-tight text-white md:text-6xl">
                Building a digital experience for a care facility.
            </h1>

            <p class="mt-8 max-w-3xl text-lg leading-8 text-gray-400">
                A complete website developed from scratch for Amazing Palace Adult
                Family Home, bringing facility information, care-team profiles and
                visitor engagement into one accessible digital platform.
            </p>

            <div class="mt-10 flex flex-wrap gap-4">
                <a href="https://amazingpalace.com" target="_blank" rel="noopener noreferrer"
                    class="rounded-full bg-emerald-400 px-7 py-4 font-semibold text-black transition hover:bg-emerald-300">
                    Visit live website
                </a>
            </div>
        </div>
    </section>

    <section class="bg-[#0b0d0e]">
        <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 md:grid-cols-3">
            <div>
                <p class="text-sm text-gray-500">Project</p>
                <p class="mt-2 font-medium text-white">Amazing Palace</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">My role</p>
                <p class="mt-2 font-medium text-white">Full-Stack Developer</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Engagement</p>
                <p class="mt-2 font-medium text-white">End-to-end development</p>
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#111315]">
        <div class="mx-auto max-w-6xl px-6 py-20">
            <div class="max-w-3xl">
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
                    The project
                </p>

                <h2 class="mt-5 text-3xl font-semibold text-white md:text-4xl">
                    Establishing a professional online presence.
                </h2>

                <p class="mt-6 leading-8 text-gray-400">
                    Amazing Palace needed a digital platform through which prospective
                    residents and their families could understand its care environment,
                    explore its facilities, meet the care team and initiate contact.
                </p>

                <p class="mt-5 leading-8 text-gray-400">
                    I developed the website from the ground up, bringing the public-facing
                    experience and visitor interaction features together in one system.
                </p>
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#0b0d0e]">
        <div class="mx-auto max-w-6xl px-6 py-20">
            <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
                Implementation
            </p>

            <h2 class="mt-5 text-3xl font-semibold text-white md:text-4xl">
                Features and functionality
            </h2>

            <div class="mt-12 grid gap-8 md:grid-cols-2">
                <div class="rounded-2xl border border-white/10 p-7">
                    <h3 class="text-xl font-semibold text-white">Public website</h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        A structured website presenting the facility, care services,
                        amenities, photographs and essential information for prospective
                        residents and their families.
                    </p>
                </div>

                <div class="rounded-2xl border border-white/10 p-7">
                    <h3 class="text-xl font-semibold text-white">User accounts</h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        Account registration and login functionality integrated into
                        the website.
                    </p>
                </div>

                <div class="rounded-2xl border border-white/10 p-7">
                    <h3 class="text-xl font-semibold text-white">Tour booking</h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        An online tour scheduling experience that allows visitors to
                        select a date and time and request a visit.
                    </p>
                </div>

                <div class="rounded-2xl border border-white/10 p-7">
                    <h3 class="text-xl font-semibold text-white">Contact and enquiries</h3>
                    <p class="mt-4 leading-7 text-gray-400">
                        Enquiry forms and contact options that make it easier for
                        prospective clients and families to reach the facility.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#111315]">
        <div class="mx-auto max-w-6xl px-6 py-20">
            <div class="max-w-3xl">
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
                    My contribution
                </p>

                <h2 class="mt-5 text-3xl font-semibold text-white md:text-4xl">
                    End-to-end software development.
                </h2>

                <p class="mt-6 leading-8 text-gray-400">
                    I was responsible for developing the website from scratch,
                    covering the complete implementation rather than working on
                    isolated frontend components or individual features.
                </p>
            </div>
        </div>
    </section>


<section class="border-t border-white/10 bg-[#111315]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
            Project screenshots
        </p>

        <h2 class="mt-5 text-3xl font-semibold text-white md:text-4xl">
            A look at the finished website.
        </h2>

        <p class="mt-5 max-w-2xl leading-8 text-gray-400">
            Selected screens from the live Amazing Palace platform,
            showcasing its public-facing experience and functionality.
        </p>

        <div class="mt-12 grid gap-8 md:grid-cols-2">
            @foreach (range(1, 6) as $number)
                <figure class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.025]">
                    <img
                        src="{{ asset('images/projects/amazing-palace/amazing' . $number . '.png') }}"
                        alt="Amazing Palace website screenshot {{ $number }}"
                        class="h-auto w-full object-cover"
                        loading="lazy"
                    >
                </figure>
            @endforeach
        </div>
    </div>
</section>

    <section class="border-t border-white/10 bg-[#0b0d0e]">
        <div class="mx-auto max-w-6xl px-6 py-20">
            <h2 class="text-3xl font-semibold text-white">
                Explore the live project
            </h2>

            <p class="mt-5 max-w-2xl leading-8 text-gray-400">
                Explore the implemented website and its visitor-facing functionality.
            </p>

            <a href="https://amazingpalace.com" target="_blank" rel="noopener noreferrer"
                class="mt-8 inline-flex rounded-full border border-emerald-400 px-7 py-4 font-semibold text-emerald-400 transition hover:bg-emerald-400 hover:text-black">
                amazingpalace.com
            </a>
        </div>
    </section>

@endsection