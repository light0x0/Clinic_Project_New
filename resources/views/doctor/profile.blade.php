@extends('layouts.main')
@section('middle')

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            {{ session('error') }}
        </div>
    </div>
@endif

<div class="min-h-screen bg-gray-50 py-12">
    <div class="  mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">My Profile</h1>
            <p class="text-lg text-gray-600">Manage your professional information and settings</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8">
                    <div class="text-center">
                        <div class="mx-auto h-32 w-32 rounded-full mb-6 shadow-lg overflow-hidden relative">
                            @if(auth()->user()->profile_picture)
                                <img id="profileImage" src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                            @else
                                <div id="profilePlaceholder" class="w-full h-full bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center">
                                    <span class="text-3xl font-bold text-white">
                                        {{ substr(auth()->user()->name ?? 'D', 0, 1) }}{{ substr(explode(' ', auth()->user()->name ?? 'R')[1] ?? 'R', 0, 1) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Dr. {{ auth()->user()->name ?? 'N/A' }}</h3>
                        <p class="text-lg text-purple-600 font-medium mb-2">{{ $doctor->specialty ?? auth()->user()->specialty ?? 'General Medicine' }}</p>
                        <p class="text-gray-500 mb-8">{{ $doctor->experience ?? auth()->user()->experience ?? '0' }} years experience</p>

                        <div class="space-y-4">
                            <div class="flex items-center text-gray-600 bg-gray-50 p-3 rounded-lg">
                                <svg class="w-5 h-5 mr-3 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span class="font-medium">{{ auth()->user()->email ?? 'N/A' }}</span>
                            </div>
                            <div class="flex items-center text-gray-600 bg-gray-50 p-3 rounded-lg">
                                <svg class="w-5 h-5 mr-3 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span class="font-medium">{{ $doctor->phone ?? 'Not provided' }}</span>
                            </div>
                            <div class="flex items-center text-gray-600 bg-gray-50 p-3 rounded-lg">
                                <svg class="w-5 h-5 mr-3 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="font-medium">{{ $doctor->address ?? 'Not provided' }}</span>
                            </div>
                        </div>

                        <form id="profilePictureForm" method="POST" action="{{ route('doctor.profile.picture') }}" enctype="multipart/form-data" class="mt-8">
                            @csrf
                            <input type="file" id="profilePictureInput" name="profile_picture" accept="image/*" class="hidden" onchange="previewAndUpload()">
                            <button type="button" onclick="document.getElementById('profilePictureInput').click()" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Change Profile Picture
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="mt-8 bg-white rounded-xl shadow-lg border border-gray-200 p-8">
                    <h4 class="text-xl font-bold text-gray-900 mb-6">Quick Stats</h4>
                    <div class="space-y-6">
                        <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-4 rounded-lg">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700 font-medium">Total Patients</span>
                                <span class="text-2xl font-bold text-blue-600">{{ $stats['total_patients'] ?? '0' }}</span>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-green-50 to-teal-50 p-4 rounded-lg">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700 font-medium">Appointments This Month</span>
                                <span class="text-2xl font-bold text-green-600">{{ $stats['monthly_appointments'] ?? '0' }}</span>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-4 rounded-lg">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700 font-medium">Years of Service</span>
                                <span class="text-2xl font-bold text-purple-600">{{ $doctor->experience ?? auth()->user()->experience ?? '0' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-indigo-50">
                        <h3 class="text-2xl font-bold text-gray-900">Professional Information</h3>
                        <p class="text-gray-600 mt-2">Update your professional details and contact information</p>
                    </div>
                    <form method="POST" action="{{ route('doctor.profile.update') }}" class="p-8 space-y-8">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-base font-semibold text-gray-700 mb-3">First Name</label>
                                <input type="text" name="first_name" value="{{ explode(' ', auth()->user()->name ?? '')[0] ?? '' }}" readonly
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl bg-gray-100 text-gray-600 cursor-not-allowed">
                                <p class="mt-2 text-xs text-gray-500">This field cannot be edited</p>
                            </div>
                            <div>
                                <label class="block text-base font-semibold text-gray-700 mb-3">Last Name</label>
                                <input type="text" name="last_name" value="{{ explode(' ', auth()->user()->name ?? '')[1] ?? '' }}" readonly
                                       class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl bg-gray-100 text-gray-600 cursor-not-allowed">
                                <p class="mt-2 text-xs text-gray-500">This field cannot be edited</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-base font-semibold text-gray-700 mb-3">Email Address</label>
                            <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}"
                                   class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300 @error('email') border-red-400 @enderror">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" name="phone" value="{{ $doctor->phone ?? auth()->user()->phone ?? '' }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('phone') border-red-500 @enderror">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">License Number</label>
                                <input type="text" name="license_number" value="{{ $doctor->license_number ?? '' }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('license_number') border-red-500 @enderror">
                                @error('license_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Specialty</label>
                                <input type="text" name="specialty" value="{{ $doctor->specialty ?? auth()->user()->specialty ?? 'General Medicine' }}" readonly
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">This field cannot be edited</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Years of Experience</label>
                                <input type="text" name="experience" value="{{ ($doctor->experience ?? auth()->user()->experience ?? '0') }} years" readonly
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">This field cannot be edited</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                            <textarea name="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('address') border-red-500 @enderror">{{ $doctor->address ?? auth()->user()->address ?? '' }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                            <textarea name="bio" rows="4" placeholder="Tell patients about yourself, your experience, and your approach to healthcare..."
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('bio') border-red-500 @enderror">{{ $doctor->bio ?? auth()->user()->bio ?? '' }}</textarea>
                            @error('bio')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Education</label>
                            <textarea name="education" rows="3" placeholder="List your medical education, certifications, and qualifications..."
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('education') border-red-500 @enderror">{{ $doctor->education ?? '' }}</textarea>
                            @error('education')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end space-x-6 pt-6 border-t border-gray-200">
                            <button type="button" onclick="showResetModal()" class="px-8 py-3 border-2 border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 font-semibold transition-all duration-300 hover:scale-105">
                                Reset Form
                            </button>
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Schedule Settings -->
                <div class="mt-8 bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-green-50 to-teal-50">
                        <h3 class="text-2xl font-bold text-gray-900">Schedule Settings</h3>
                        <p class="text-gray-600 mt-2">Configure your working hours and availability</p>
                    </div>
                    <form method="POST" action="{{ route('doctor.schedule.update') }}" class="p-8">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-base font-semibold text-gray-700 mb-3">Working Hours Start</label>
                                <input type="time" name="work_start" value="{{ $doctor->work_start ?? '09:00' }}"
                                       class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300 @error('work_start') border-red-400 @enderror">
                                @error('work_start')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-base font-semibold text-gray-700 mb-3">Working Hours End</label>
                                <input type="time" name="work_end" value="{{ $doctor->work_end ?? '17:00' }}"
                                       class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300 @error('work_end') border-red-400 @enderror">
                                @error('work_end')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-8">
                            <label class="block text-base font-semibold text-gray-700 mb-4">Working Days</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                    <label class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                                        <input type="checkbox" name="working_days[]" value="{{ $day }}"
                                               class="rounded border-gray-300 text-green-600 focus:ring-green-500 w-5 h-5"
                                               {{ in_array($day, explode(',', $doctor->working_days ?? 'Monday,Tuesday,Wednesday,Thursday,Friday')) ? 'checked' : '' }}>
                                        <span class="ml-3 font-medium text-gray-700">{{ $day }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('working_days')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-8 flex justify-end pt-6 border-t border-gray-200">
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                                Update Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Confirmation Modal -->
<div id="resetModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Reset Form</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">
                    Are you sure you want to reset all changes? This will restore the original values.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button id="confirmReset" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                    Reset
                </button>
                <button id="cancelReset" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-24 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Show reset modal
function showResetModal() {
    document.getElementById('resetModal').classList.remove('hidden');
}

// Hide reset modal
function hideResetModal() {
    document.getElementById('resetModal').classList.add('hidden');
}

// Reset form function
function resetForm() {
    location.reload();
}

// Modal event listeners
document.getElementById('confirmReset').addEventListener('click', function() {
    hideResetModal();
    resetForm();
});

document.getElementById('cancelReset').addEventListener('click', function() {
    hideResetModal();
});

// Close modal when clicking outside
document.getElementById('resetModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideResetModal();
    }
});

// Auto-hide success/error messages
document.addEventListener('DOMContentLoaded', function() {
    const messages = document.querySelectorAll('.fixed.top-4.right-4');
    messages.forEach(function(message) {
        setTimeout(function() {
            message.style.opacity = '0';
            setTimeout(function() {
                message.remove();
            }, 300);
        }, 5000);
    });
});

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    isValid = false;
                } else {
                    field.classList.remove('border-red-500');
                }
            });

            if (!isValid) {
                e.preventDefault();
                showError('Please fill in all required fields.');
            }
        });
    });
});

// Show error message
function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg';
    errorDiv.innerHTML = `
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            ${message}
        </div>
    `;
    document.body.appendChild(errorDiv);

    setTimeout(function() {
        errorDiv.style.opacity = '0';
        setTimeout(function() {
            errorDiv.remove();
        }, 300);
    }, 5000);
}

// Show success message
function showSuccess(message) {
    const successDiv = document.createElement('div');
    successDiv.className = 'fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg';
    successDiv.innerHTML = `
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            ${message}
        </div>
    `;
    document.body.appendChild(successDiv);

    setTimeout(function() {
        successDiv.style.opacity = '0';
        setTimeout(function() {
            successDiv.remove();
        }, 300);
    }, 5000);
}

// Preview and upload profile picture
function previewAndUpload() {
    const input = document.getElementById('profilePictureInput');
    const file = input.files[0];

    if (!file) return;

    // Validate file type
    if (!file.type.startsWith('image/')) {
        showError('Please select a valid image file.');
        return;
    }

    // Validate file size (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
        showError('Image size must be less than 5MB.');
        return;
    }

    // Preview the image
    const reader = new FileReader();
    reader.onload = function(e) {
        const profileImage = document.getElementById('profileImage');
        const profilePlaceholder = document.getElementById('profilePlaceholder');

        if (profileImage) {
            profileImage.src = e.target.result;
        } else {
            // Replace placeholder with image
            profilePlaceholder.innerHTML = `<img id="profileImage" src="${e.target.result}" alt="Profile Picture" class="w-full h-full object-cover">`;
        }
    };
    reader.readAsDataURL(file);

    // Upload the image
    const formData = new FormData();
    formData.append('profile_picture', file);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

    fetch('{{ route("doctor.profile.picture") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('Profile picture updated successfully!');
        } else {
            showError(data.message || 'Failed to update profile picture.');
        }
    })
    .catch(error => {
        showError('An error occurred while uploading the image.');
        console.error('Error:', error);
    });
}
</script>

@endsection
