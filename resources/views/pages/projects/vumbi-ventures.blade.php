
@extends('layouts.public')

@section('meta_title', 'Vumbi Ventures | Travel Business & Digital Development')
@section('meta_description', 'Vumbi Ventures is a travel business built around discovering overlooked destinations and creating remarkable travel experiences through digital business development.')

@section('content')

<section class="border-b border-white/10 bg-[#101216]">
    <div class="mx-auto max-w-6xl px-6 py-14">
        <a href="{{ route('home') }}#work"
           class="text-sm text-emerald-400 hover:text-emerald-300">
            ← Back to selected work
        </a>

        <p class="mt-12 text-sm font-medium uppercase tracking-[0.25em] text-emerald-400">
            Selected project / Business & Product Development
        </p>

        <h1 class="mt-6 max-w-4xl text-5xl font-semibold leading-tight text-white md:text-7xl">
            Turning overlooked destinations into remarkable travel experiences.
        </h1>

        <p class="mt-8 max-w-2xl text-lg leading-8 text-gray-400">
            Building a travel business that connects people with destinations,
            experiences and opportunities through digital platforms and
            practical travel operations.
        </p>

        <div class="mt-12 grid gap-8 border-t border-white/10 pt-8 sm:grid-cols-3">
            <div>
                <p class="text-sm text-gray-500">Business</p>
                <p class="mt-2 font-medium text-white">Vumbi Ventures</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Role</p>
                <p class="mt-2 font-medium text-white">Founder & Business Developer</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Established</p>
                <p class="mt-2 font-medium text-white">2024</p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-white/10">
    <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 md:grid-cols-2">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
                The vision
            </p>
            <h2 class="mt-5 text-2xl font-semibold text-white">
                From overlooked places, we build remarkable solutions.
            </h2>
        </div>

        <div class="leading-8 text-gray-400">
            <p>
                Vumbi Ventures was founded around the idea that remarkable
                destinations and experiences can exist beyond the places
                that receive the most attention.
            </p>
            <p class="mt-5">
                The business focuses on developing accessible travel
                experiences, connecting customers with destinations and
                building a sustainable travel operation.
            </p>
        </div>
    </div>
</section>

<section class="border-b border-white/10 bg-[#111315]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            Business development
        </p>

        <h2 class="mt-5 max-w-3xl text-3xl font-semibold text-white">
            Building the business beyond the website.
        </h2>

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Product and experience design</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Developing travel packages and customer experiences
                    around destinations, activities, transport and
                    accommodation partnerships.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Digital presence</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Building and maintaining the company's website and
                    digital channels to present travel offerings and
                    support customer enquiries.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Customer acquisition</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Developing organic social media, digital marketing
                    and direct customer engagement strategies to
                    generate travel enquiries and bookings.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Travel operations</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Coordinating transport and accommodation partners,
                    package logistics, customer communication and
                    booking workflows.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-white/10">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            Selected experiences
        </p>

        <h2 class="mt-5 text-3xl font-semibold text-white">
            Travel products and destinations
        </h2>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Hell's Gate & Kereita</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Developing adventure day-trip offerings that connect
                    customers with outdoor activities and destination
                    experiences.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 p-7">
                <h3 class="text-xl font-semibold text-white">Tsavo East & Ngutini</h3>
                <p class="mt-4 leading-7 text-gray-400">
                    Developing safari travel offerings through transport
                    and accommodation partnerships.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-white/10 bg-[#111315]">
    <div class="mx-auto max-w-6xl px-6 py-20">
        <p class="text-sm uppercase tracking-[0.2em] text-emerald-400">
            Technology and business systems
        </p>

        <h2 class="mt-5 text-3xl font-semibold text-white">
            Connecting digital tools with business operations.
        </h2>

        <div class="mt-8 flex flex-wrap gap-3">
            @foreach ([
                'Laravel',
                'PHP',
                'MySQL',
                'Responsive Web Development',
                'SEO',
                'Digital Marketing',
                'Customer Acquisition',
                'Booking Workflows',
                'Business Process Design',
                'Partner Coordination'
            ] as $capability)
                <span class="rounded-full border border-white/10 px-5 py-3 text-sm text-gray-300">
                    {{ $capability }}
                </span>
            @endforeach
        </div>
    </div>
</section>

<section>
    <div class="mx-auto max-w-6xl px-6 py-20">
        <h2 class="text-3xl font-semibold text-white">
            Interested in building a practical digital business?
        </h2>

        <p class="mt-5 text-gray-400">
            Let's discuss how technology and business development
            can work together to solve real problems.
        </p>

        <a href="{{ route('home') }}#contact"
           class="mt-8 inline-flex rounded-full bg-emerald-400 px-7 py-4 font-semibold text-black transition hover:bg-emerald-300">
            Discuss a project
        </a>
    </div>
</section>

@endsection
