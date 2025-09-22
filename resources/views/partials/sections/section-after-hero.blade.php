@php
    $cars = \App\Models\Car::all();
@endphp

<!-- Booking Modal -->
<div id="bookingModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg w-full max-w-md">
        <div class="flex justify-between items-center p-4 border-b">
            <h3 class="text-xl font-semibold text-gray-800">Book <span id="carName"></span></h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="bookingForm" action="{{ route('bookings.store') }}" method="POST" class="p-6" onsubmit="return handleBookingFormSubmit(event)">
            @csrf
            <input type="hidden" name="car_id" id="carId">
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Full Name</label>
                <input type="text" name="name" id="name" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
                <input type="email" name="email" id="email" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="pickup_date">Pickup Date</label>
                    <input type="date" name="pickup_date" id="pickup_date" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="return_date">Return Date</label>
                    <input type="date" name="return_date" id="return_date" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <p id="availabilityMessage" class="text-sm mt-1"></p>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="message">Special Requests</label>
                <textarea name="message" id="message" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeModal()" 
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </button>
                <button type="submit" id="submitBtn" 
                        class="px-6 py-2 bg-[#000000] text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 cursor-pointer flex items-center justify-center">
                    <span class="submit-text">Confirm Booking</span>
                    <svg id="loadingSpinner" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<section class="py-8 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Our Fleet</h2>
            <div class="w-20 h-[2px] bg-[#000000] mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @foreach($cars as $car)
            <div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-xl hover:-translate-y-2" data-aos="fade-up">
                <div class="h-48 bg-gray-100 overflow-hidden">
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="w-full h-full object-contain p-4">
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="text-xl font-bold text-gray-800">{{ $car->name }}</h3>
                        <span class="text-lg font-semibold text-[#000000]">${{ $car->price }}<span class="text-sm text-gray-500">/day</span></span>
                    </div>
                    <p class="text-gray-600 mb-4">{{ $car->description }}</p>
                    <div class="flex items-center text-sm text-gray-500 space-x-4 mb-4">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            {{ $car->passenger }} Passengers
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            {{ $car->doors }} Doors
                        </span>
                    </div>
                    <button onclick="openModal('{{ $car->id }}', '{{ $car->name }}')" class="w-full text-center text-white font-semibold py-2 px-4 rounded transition duration-300 bg-[#000000] cursor-pointer hover:bg-[#000000]">
                        Rent Now
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    #loadingSpinner {
        width: 1.25rem;
        height: 1.25rem;
    }
</style>

<script>
    // Make functions globally available
    async function handleBookingFormSubmit(event) {
        event.preventDefault();
        
        const form = event.target;
        const submitBtn = form.querySelector('#submitBtn');
        const submitText = submitBtn.querySelector('.submit-text');
        const spinner = submitBtn.querySelector('#loadingSpinner');
        
        // Ensure availability before submitting
        const carId = document.getElementById('carId').value;
        const pickupDate = document.getElementById('pickup_date').value;
        const returnDate = document.getElementById('return_date').value;
        
        if (!carId || !pickupDate || !returnDate) {
            return false;
        }
        
        const available = await checkAvailability(carId, pickupDate, returnDate);
        if (!available) {
            await Swal.fire({
                icon: 'warning',
                title: 'Dates not available',
                text: 'Selected dates overlap with an existing booking. Please choose different dates.',
                confirmButtonColor: '#000000',
            });
            return false;
        }
        
        // Disable the submit button and show loading state
        submitBtn.disabled = true;
        submitText.textContent = 'Processing...';
        spinner.classList.remove('hidden');
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(new FormData(form))
            });
            
            const result = await response.json();
            console.log(result);
            if (response.ok) {
                // Show success message
                await Swal.fire({
                    icon: 'success',
                    title: 'Booking Successful!',
                    text: 'Your booking has been submitted successfully. We will contact you shortly.',
                    confirmButtonColor: '#000000',
                });
                
                // Reset form and close modal
                form.reset();
                closeModal();
            } else {
                // Show error message
                let errorMessage = 'An error occurred while processing your booking.';
                if (result.errors) {
                    errorMessage = Object.values(result.errors).join('\n');
                } else if (result.message) {
                    errorMessage = result.message;
                }
                
                await Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage,
                    confirmButtonColor: '#000000',
                });
            }
        } catch (error) {
            console.error('Error:', error);
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An unexpected error occurred. Please try again.',
                confirmButtonColor: '#000000',
            });
        } finally {
            // Re-enable the submit button and reset loading state
            submitBtn.disabled = false;
            submitText.textContent = 'Confirm Booking';
            spinner.classList.add('hidden');
        }
        
        return false;
    }
    
    window.openModal = function(carId, carName) {
        document.getElementById('carId').value = carId;
        document.getElementById('carName').textContent = carName;
        document.getElementById('bookingModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    window.closeModal = function() {
        document.getElementById('bookingForm').reset();
        document.getElementById('availabilityMessage').textContent = '';
        document.getElementById('bookingModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('bookingModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        }

        const today = new Date().toISOString().split('T')[0];
        document.getElementById('pickup_date').min = today;
        document.getElementById('return_date').min = today;

        document.getElementById('pickup_date').addEventListener('change', function() {
            document.getElementById('return_date').min = this.value;
            triggerAvailabilityCheck();
        });
        document.getElementById('return_date').addEventListener('change', function() {
            triggerAvailabilityCheck();
        });
    });

    async function checkAvailability(carId, pickupDate, returnDate) {
        const messageEl = document.getElementById('availabilityMessage');
        const submitBtn = document.getElementById('submitBtn');
        try {
            const response = await fetch('{{ route('bookings.check') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ car_id: carId, pickup_date: pickupDate, return_date: returnDate })
            });

            // Handle validation errors gracefully
            if (!response.ok) {
                let errorText = 'Please check the selected dates.';
                try {
                    const err = await response.json();
                    if (err && err.errors) {
                        errorText = Object.values(err.errors).flat().join(' ');
                    } else if (err && err.message) {
                        errorText = err.message;
                    }
                } catch (_) { /* ignore json parse errors */ }
                messageEl.textContent = errorText;
                messageEl.className = 'text-sm mt-1 text-red-600';
                submitBtn.disabled = true;
                return false;
            }

            const result = await response.json();
            if (result.available) {
                messageEl.textContent = 'The car is available for the selected dates.';
                messageEl.className = 'text-sm mt-1 text-green-600';
                submitBtn.disabled = false;
            } else {
                messageEl.textContent = 'Selected dates are not available. Please choose different dates.';
                messageEl.className = 'text-sm mt-1 text-red-600';
                submitBtn.disabled = true;
            }
            return !!result.available;
        } catch (e) {
            console.error(e);
            messageEl.textContent = 'Unable to check availability at the moment. Please try again.';
            messageEl.className = 'text-sm mt-1 text-red-600';
            submitBtn.disabled = true;
            return false;
        }
    }

    function triggerAvailabilityCheck() {
        const carId = document.getElementById('carId').value;
        const pickupDate = document.getElementById('pickup_date').value;
        const returnDate = document.getElementById('return_date').value;
        const submitBtn = document.getElementById('submitBtn');
        if (!carId || !pickupDate || !returnDate) {
            submitBtn.disabled = true;
            return;
        }
        checkAvailability(carId, pickupDate, returnDate);
    }
</script>