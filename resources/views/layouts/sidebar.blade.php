<aside id="sidebar" class="w-16 hover:w-64 h-full bg-gradient-to-b from-purple-900 via-purple-800 to-black text-white flex flex-col shadow-lg flex-shrink-0 hidden md:flex transition-all duration-300 ease-in-out group">

            @php
            $user = auth()->user();
        @endphp

    <div class="p-4 group-hover:p-6 text-center border-b border-purple-700 flex flex-col items-center transition-all duration-300">
        <img src="{{ asset('logo.jpg') }}" alt="Clinic Logo" class="w-8 h-8 group-hover:w-15 group-hover:h-15 object-contain mb-1 group-hover:mb-1 rounded-md shadow-md transition-all duration-300" />

        <h1 class="text-sm group-hover:text-2xl font-extrabold tracking-wide opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden">hello  {{$user->name}}</h1>
    </div>

    <nav class="flex-1 p-2 group-hover:p-4 space-y-2 group-hover:space-y-3 transition-all duration-300">

        @if($user->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Dashboard</span>
            </a>
            <a href="{{ route('admin.patients') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Patients">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M15 11a4 4 0 11-6 0 4 4 0 016 0z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Patients</span>
            </a>
            <a href="{{ route('admin.doctors') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Doctors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zM12 14v7" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Doctors</span>
            </a>
            <a href="{{ route('admin.appointments') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Appointments">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Appointments</span>
            </a>
            <a href="{{ route('admin.medicines') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Medicines">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Medicines</span>
            </a>
            <a href="{{ route('admin.payments') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Payments">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Payments</span>
            </a>

            <a href="/chatify" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Chat">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Chat</span>
            </a>

        @elseif($user->role === 'doctor')
            <a href="{{ route('doctor.dashboard') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Dashboard</span>
            </a>
            <a href="{{ route('doctor.patients') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="My Patients">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M15 11a4 4 0 11-6 0 4 4 0 016 0z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">My Patients</span>
            </a>
            <a href="{{ route('doctor.appointments') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="My Appointments">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">My Appointments</span>
            </a>
            <a href="{{ route('doctor.prescriptions') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Prescriptions">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Prescriptions</span>
            </a>
            <a href="/chatify" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Chat">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Chat</span>
            </a>

        @elseif($user->role === 'patient')
            <a href="{{ route('patient.dashboard') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Dashboard</span>
            </a>
            <a href="{{ route('patient.appointments') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="My Appointments">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">My Appointments</span>
            </a>

            <a href="{{ route('patient.pharmacy') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Online Pharmacy">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Online Pharmacy</span>
            </a>


            <a href="{{ route('patient.prescriptions') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="My Prescriptions">
<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5a2.25 2.25 0 002.25-2.25m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5a2.25 2.25 0 012.25 2.25v7.5" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">My Prescriptions</span>
            </a>

            <a href="{{ route('patient.health-tips') }}" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Health Tips">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Health Tips</span>
            </a>

            <a href="/chatify" class="flex items-center px-2 group-hover:px-4 py-3 rounded-md bg-purple-800 hover:bg-purple-700 transition-all duration-300 ease-in-out shadow-sm hover:shadow-md relative group/item" title="Chat">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Chat</span>
            </a>
        @endif
    </nav>

    <div class="p-2 group-hover:p-4 border-t border-purple-700 transition-all duration-300">
        <form method="POST" action="{{ route('logout') }}" id="logout-form">
            @csrf
            <button type="button" onclick="handleLogout()" class="flex items-center w-full text-left px-2 group-hover:px-4 py-3 text-red-400 hover:text-white hover:bg-red-600 rounded-md transition-all duration-300 ease-in-out shadow-sm hover:shadow-md" title="Logout">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H7a3 3 0 01-3-3V7a3 3 0 013-3h3a3 3 0 013 3v1" />
                </svg>
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap overflow-hidden ml-0 group-hover:ml-0">Logout</span>
            </button>
        </form>
    </div>

<script>
function handleLogout() {
    // Get fresh CSRF token
    fetch('/csrf-token', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        // Update CSRF token in form
        const csrfInput = document.querySelector('#logout-form input[name="_token"]');
        if (csrfInput) {
            csrfInput.value = data.csrf_token;
        }

        // Update meta tag for future requests
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) {
            metaTag.setAttribute('content', data.csrf_token);
        }

        // Submit logout form
        document.getElementById('logout-form').submit();
    })
    .catch(error => {
        console.error('Error refreshing CSRF token:', error);
        // Fallback: try to logout anyway
        document.getElementById('logout-form').submit();
    });
}
</script>
</aside>
