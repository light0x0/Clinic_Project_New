<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Life Clinic - Healthcare Management System</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('logo.jpg') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('logo.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.jpg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
            <!-- Mobile Header -->
            <div class="md:hidden bg-white shadow-sm border-b border-gray-200 p-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-xl font-bold text-gray-900">Life Clinic Clinic</h1>
                    <button class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                @yield('middle')
            </main>

            <!-- Footer -->
            @include('layouts.footer')
        </div>
    </div>

    <!-- Universal Modal -->
    <div id="universal-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 id="modal-title" class="text-lg font-medium text-gray-900">Information</h3>
                    <button id="modal-close" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div id="modal-content" class="text-sm text-gray-600 mb-6">
                    <!-- Content will be inserted here -->
                </div>
                <div id="modal-actions" class="flex justify-end space-x-3">
                    <button id="modal-cancel" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md transition-colors">
                        Cancel
                    </button>
                    <button id="modal-confirm" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-md transition-colors">
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal JavaScript -->
    <script>
        // Universal Modal System
        class UniversalModal {
            constructor() {
                this.modal = document.getElementById('universal-modal');
                this.title = document.getElementById('modal-title');
                this.content = document.getElementById('modal-content');
                this.actions = document.getElementById('modal-actions');
                this.closeBtn = document.getElementById('modal-close');
                this.cancelBtn = document.getElementById('modal-cancel');
                this.confirmBtn = document.getElementById('modal-confirm');

                this.init();
            }

            init() {
                // Close modal events
                this.closeBtn.addEventListener('click', () => this.close());
                this.cancelBtn.addEventListener('click', () => this.close());

                // Close on outside click
                this.modal.addEventListener('click', (e) => {
                    if (e.target === this.modal) {
                        this.close();
                    }
                });

                // Close on Escape key
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !this.modal.classList.contains('hidden')) {
                        this.close();
                    }
                });
            }

            show(options = {}) {
                const {
                    title = 'Information',
                    content = '',
                    type = 'info', // info, success, warning, error, confirm
                    confirmText = 'OK',
                    cancelText = 'Cancel',
                    showCancel = false,
                    onConfirm = null,
                    onCancel = null
                } = options;

                this.title.textContent = title;
                this.content.innerHTML = content;

                // Update confirm button
                this.confirmBtn.textContent = confirmText;
                this.confirmBtn.className = `px-4 py-2 rounded-md transition-colors ${this.getButtonClass(type)}`;

                // Show/hide cancel button
                if (showCancel) {
                    this.cancelBtn.textContent = cancelText;
                    this.cancelBtn.classList.remove('hidden');
                } else {
                    this.cancelBtn.classList.add('hidden');
                }

                // Set up event handlers
                this.confirmBtn.onclick = () => {
                    if (onConfirm) onConfirm();
                    this.close();
                };

                this.cancelBtn.onclick = () => {
                    if (onCancel) onCancel();
                    this.close();
                };

                // Show modal
                this.modal.classList.remove('hidden');
                this.confirmBtn.focus();
            }

            close() {
                this.modal.classList.add('hidden');
            }

            getButtonClass(type) {
                switch (type) {
                    case 'success':
                        return 'bg-green-600 hover:bg-green-700 text-white';
                    case 'warning':
                        return 'bg-yellow-600 hover:bg-yellow-700 text-white';
                    case 'error':
                        return 'bg-red-600 hover:bg-red-700 text-white';
                    case 'confirm':
                        return 'bg-blue-600 hover:bg-blue-700 text-white';
                    default:
                        return 'bg-purple-600 hover:bg-purple-700 text-white';
                }
            }
        }

        // Initialize modal when DOM is loaded
        let universalModal;
        document.addEventListener('DOMContentLoaded', function() {
            universalModal = new UniversalModal();
        });

        // Global helper functions
        function showModal(options) {
            if (universalModal) {
                universalModal.show(options);
            }
        }

        function showInfo(title, content) {
            showModal({ title, content, type: 'info' });
        }

        function showSuccess(title, content) {
            showModal({ title, content, type: 'success' });
        }

        function showWarning(title, content) {
            showModal({ title, content, type: 'warning' });
        }

        function showError(title, content) {
            showModal({ title, content, type: 'error' });
        }

        function showConfirm(title, content, onConfirm, onCancel = null) {
            showModal({
                title,
                content,
                type: 'confirm',
                showCancel: true,
                confirmText: 'Confirm',
                onConfirm,
                onCancel
            });
        }

        function showComingSoon(feature) {
            showInfo('Coming Soon', `The <strong>${feature}</strong> feature is currently under development and will be available soon.`);
        }
    </script>
    @stack('scripts')
</body>
</html>
