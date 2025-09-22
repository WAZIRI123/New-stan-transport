@extends('layouts.app')

@section('content')
    {{-- Hero Section with Page Title --}}
    @include('partials.sections.page-hero', [
        'image' => asset('images/image-used/cars.png'),
        'title' => 'FAQs',
        'subtitle' => 'Frequently Asked Questions'
    ])

    <section class="py-12 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <h2 class="text-3xl font-bold text-gray-900">Got questions? We’ve got answers.</h2>
                <p class="mt-2 text-gray-600">Below are answers to the most common questions about bookings, payments, and our services.</p>
            </div>

            <div class="mt-8 divide-y divide-gray-200 border border-gray-200 rounded-xl overflow-hidden">
                <details class="group p-6" open>
                    <summary class="flex cursor-pointer items-center justify-between list-none">
                        <h3 class="text-lg font-semibold text-gray-900">How do I make a booking?</h3>
                        <span class="ml-4 rounded-full border border-gray-300 p-1 text-gray-500 transition group-open:rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        You can book directly through our website using the "Book Now" option on each service or package. For custom requests, please contact us via the contact page or call us at the number shown in the header.
                    </div>
                </details>

                <details class="group p-6">
                    <summary class="flex cursor-pointer items-center justify-between list-none">
                        <h3 class="text-lg font-semibold text-gray-900">What payment methods do you accept?</h3>
                        <span class="ml-4 rounded-full border border-gray-300 p-1 text-gray-500 transition group-open:rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        We accept major credit/debit cards, mobile money, and bank transfers. Payment instructions are provided during the booking process.
                    </div>
                </details>

                <details class="group p-6">
                    <summary class="flex cursor-pointer items-center justify-between list-none">
                        <h3 class="text-lg font-semibold text-gray-900">Can I modify or cancel my booking?</h3>
                        <span class="ml-4 rounded-full border border-gray-300 p-1 text-gray-500 transition group-open:rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        Yes. You can request changes or cancellations by contacting our support team. Policies vary by service type; please review the terms shown during booking.
                    </div>
                </details>

                <details class="group p-6">
                    <summary class="flex cursor-pointer items-center justify-between list-none">
                        <h3 class="text-lg font-semibold text-gray-900">Do you provide airport transfers?</h3>
                        <span class="ml-4 rounded-full border border-gray-300 p-1 text-gray-500 transition group-open:rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        Absolutely. We offer reliable airport pickup and drop-off services. Specify your flight details during booking for seamless coordination.
                    </div>
                </details>

                <details class="group p-6">
                    <summary class="flex cursor-pointer items-center justify-between list-none">
                        <h3 class="text-lg font-semibold text-gray-900">Are your drivers professional and licensed?</h3>
                        <span class="ml-4 rounded-full border border-gray-300 p-1 text-gray-500 transition group-open:rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        Yes. All our drivers are trained, licensed, and experienced with excellent local knowledge to ensure your safety and comfort.
                    </div>
                </details>

                <details class="group p-6">
                    <summary class="flex cursor-pointer items-center justify-between list-none">
                        <h3 class="text-lg font-semibold text-gray-900">What if my flight is delayed?</h3>
                        <span class="ml-4 rounded-full border border-gray-300 p-1 text-gray-500 transition group-open:rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        We monitor flights where possible and adjust pickup times accordingly. Please share your updated arrival information with our team.
                    </div>
                </details>
            </div>

            <div class="mt-10">
                <h3 class="text-xl font-semibold text-gray-900">Still need help?</h3>
                <p class="mt-2 text-gray-700">Reach out via the <a href="{{ route('contact') }}" class="text-blue-600 hover:text-blue-700 underline">contact page</a> or call us directly at <a href="tel:+255658861101" class="text-blue-600 hover:text-blue-700 underline">+255 658 861 101</a>.</p>
            </div>
        </div>
    </section>
@endsection