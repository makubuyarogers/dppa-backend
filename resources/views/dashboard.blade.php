<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPPace - Patient Dashboard</title>
    <!-- Flowbite CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Poppins Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#146434',
                        secondary: '#4B5563',
                        surface: '#F3F4F6',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-surface">
    <!-- Navbar -->
    <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start">
                    <button data-drawer-target="sidebar" data-drawer-toggle="sidebar" aria-controls="sidebar" type="button"
                        class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                        <span class="sr-only">Open sidebar</span>
                        <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path clip-rule="evenodd" fill-rule="evenodd"
                                d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                            </path>
                        </svg>
                    </button>
                    <a href="/dashboard" class="flex ms-2 md:me-24">
                        <img src="https://flowbite.com/docs/images/logo.svg" class="h-8 me-3 ml-2" alt="DPPace Logo" />
                        <span
                            class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap dark:text-white ml-4">DPPace</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- User Profile Dropdown -->
                    <div class="relative">
                        <button type="button" class="flex items-center text-sm rounded-full focus:outline-none"
                            aria-expanded="false" data-dropdown-toggle="dropdown-user">
                            <img class="w-8 h-8 rounded-full"
                                src="{{ asset('avarta.png')}}" alt="user photo">
                            <span class="ml-2 text-gray-900 dark:text-white"
                                id="userName">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="hidden absolute right-0 mt-2 w-48 bg-white divide-y divide-gray-100 rounded-lg shadow-lg dark:bg-gray-700 dark:divide-gray-600"
                            id="dropdown-user">
                            <div class="px-4 py-3">
                                <p class="text-sm text-gray-900 dark:text-white" id="dropdownUserName">
                                    {{ auth()->user()->name }}</p>
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-gray-300"
                                    id="dropdownUserEmail">{{ auth()->user()->email }}</p>
                            </div>
                            <ul class="py-1">
                                <li>
                                    <form id="logout-form" method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
                                            <i class="fas fa-sign-out-alt me-2"></i> Sign out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700"
        aria-label="Sidebar">
        <div class="h-full px-3 pb-4 overflow-y-auto bg-white dark:bg-gray-800">
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="/dashboard"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-primary hover:text-white group">
                        <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-white"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="ms-3 mx-2">Consent Forms</span>
                    </a>
                </li>
                @if (auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Doctor')
                    <li>
                        <a href="/dashboard#user-management"
                            class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-primary hover:text-white group">
                            <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 20 18">
                                <path
                                    d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z" />
                            </svg>
                            <span class="ms-3 mx-2">User Management</span>
                        </a>
                    </li>
                @endif
                <li>
                    <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-primary hover:text-white group w-full text-left">
                            <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-white"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 18 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M1 8h11m0 0L8 4m4 4-4 4m4-11h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3" />
                            </svg>
                            <span class="ms-3 mx-2">Sign Out</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="p-4 sm:ml-64 mt-14">
        <!-- Consent Forms Card -->
        <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Consent Forms</h3>
            <div class="mb-4 flex space-x-4">
                @if (auth()->user()->role->name === 'Patient')
                    <button onclick="openUploadConsentModal()"
                        class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">Upload
                        Consent Form</button>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            @if (auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Doctor')
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    User</th>
                            @endif
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                File</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Status</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Date</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($consentForms as $form)
                            <tr>
                                @if (auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Doctor')
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $form->user->name ?? 'N/A' }}</td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ basename($form->file_path) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ $form->status }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ $form->created_at->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('consent-forms.download', $form->id) }}"
                                        class="text-primary hover:underline">Download</a>
                                    @if (auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Doctor')
                                        <form action="{{ route('consent-forms.destroy', $form->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline ml-4"
                                                onclick="return confirm('Are you sure you want to delete this consent form?')">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- User Management Card (Admin and Doctor Only) -->
        @if (auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Doctor')
            <div id="user-management" class="mb-6 bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">User Management</h3>
                <div class="mb-4 flex space-x-4">
                    <button onclick="openCreateUserModal()"
                        class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">Create
                        User</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Name</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Email</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Hospital</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Role</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTable"
                            class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <!-- Populated via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Footer -->
        <footer class="bg-white rounded-lg mt-10 shadow dark:bg-gray-800">
            <div class="w-full mx-auto max-w-screen-xl p-4 md:flex md:items-center md:justify-between">
                <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2025 DPPace. All Rights
                    Reserved.</span>
                <ul
                    class="flex flex-wrap items-center mt-3 text-sm font-medium text-gray-500 dark:text-gray-400 sm:mt-0">
                    <li><a href="#" class="hover:underline me-4 md:me-6">About</a></li>
                    <li><a href="#" class="hover:underline me-4 md:me-6">Privacy Policy</a></li>
                    <li><a href="#" class="hover:underline">Contact</a></li>
                </ul>
            </div>
        </footer>
    </div>

    <!-- Upload Consent Form Modal -->
    <div id="uploadConsentModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true"></span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                                Upload Consent Form</h3>
                            <div class="mt-2">
                                <form id="uploadConsentForm" action="{{ route('consent-forms.store') }}"
                                    method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    @if (auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Doctor')
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">User</label>
                                            <select name="user_id"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                                <option value="">Select a user</option>
                                                @foreach (\App\Models\User::whereDoesntHave('consentForms')->get() as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('user_id')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    @else
                                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                    @endif
                                    <div>
                                        <label
                                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Consent
                                            Form (PDF)</label>
                                        <input type="file" name="consent_form" accept=".pdf"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            required>
                                        @error('consent_form')
                                            <p class="text-red-600 text-sm">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div id="uploadConsentError" class="text-red-600 text-sm hidden"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" form="uploadConsentForm"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-green-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Upload</button>
                    <button type="button" onclick="closeUploadConsentModal()"
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Create User Modal (Admin and Doctor Only) -->
    @if (auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Doctor')
        <div id="createUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true"></span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white"
                                    id="modal-title">Create User</h3>
                                <div class="mt-2">
                                    <form id="createUserForm" action="{{ route('users.store') }}" method="POST"
                                        class="space-y-4">
                                        @csrf
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                                            <input type="text" name="name" id="createUserName"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                            @error('name')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                            <input type="email" name="email" id="createUserEmail"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                            @error('email')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                                            <input type="password" name="password" id="createUserPassword"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                            @error('password')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm
                                                Password</label>
                                            <input type="password" name="password_confirmation"
                                                id="createUserPasswordConfirmation"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Hospital</label>
                                            <select name="hospital_id" id="createUserHospital"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                                <option value="">Select a hospital</option>
                                                @foreach (\App\Models\Hospital::all() as $hospital)
                                                    <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('hospital_id')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Role</label>
                                            <select name="role_id" id="createUserRole"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                                <option value="">Select a role</option>
                                                @foreach (\App\Models\Role::all() as $role)
                                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('role_id')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div id="createUserError" class="text-red-600 text-sm hidden"></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="createUserForm"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-green-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Create
                            User</button>
                        <button type="button" onclick="closeCreateUserModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit User Modal -->
        <div id="editUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true"></span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white"
                                    id="modal-title">Edit User</h3>
                                <div class="mt-2">
                                    <form id="editUserForm" action="" method="POST" class="space-y-4">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="user_id" id="editUserId">
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                                            <input type="text" name="name" id="editUserName"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                            @error('name')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                            <input type="email" name="email" id="editUserEmail"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                            @error('email')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Hospital</label>
                                            <select name="hospital_id" id="editUserHospital"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                                <option value="">Select a hospital</option>
                                                @foreach (\App\Models\Hospital::all() as $hospital)
                                                    <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('hospital_id')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Role</label>
                                            <select name="role_id" id="editUserRole"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                required>
                                                <option value="">Select a role</option>
                                                @foreach (\App\Models\Role::all() as $role)
                                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('role_id')
                                                <p class="text-red-600 text-sm">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div id="editUserError" class="text-red-600 text-sm hidden"></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" form="editUserForm"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-green-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Save
                            Changes</button>
                        <button type="button" onclick="closeEditUserModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script>
        function openUploadConsentModal() {
            document.getElementById('uploadConsentModal').classList.remove('hidden');
        }

        function closeUploadConsentModal() {
            document.getElementById('uploadConsentModal').classList.add('hidden');
            document.getElementById('uploadConsentError').classList.add('hidden');
            document.getElementById('uploadConsentForm').reset();
        }

        // Handle Upload Consent Form Submission
        document.getElementById('uploadConsentForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();
                if (response.ok) {
                    alert('Consent form uploaded successfully!');
                    closeUploadConsentModal();
                    window.location.reload(); // Refresh to update consent forms table
                } else {
                    document.getElementById('uploadConsentError').classList.remove('hidden');
                    document.getElementById('uploadConsentError').textContent = data.message || 'Failed to upload consent form.';
                }
            } catch (error) {
                document.getElementById('uploadConsentError').classList.remove('hidden');
                document.getElementById('uploadConsentError').textContent = 'An error occurred. Please try again.';
            }
        });

        @if (auth()->user()->role->name === 'Admin' || auth()->user()->role->name === 'Doctor')
            function openCreateUserModal() {
                document.getElementById('createUserModal').classList.remove('hidden');
            }

            function closeCreateUserModal() {
                document.getElementById('createUserModal').classList.add('hidden');
                document.getElementById('createUserError').classList.add('hidden');
                document.getElementById('createUserForm').reset();
            }

            function openEditUserModal(userId) {
                fetch('{{ route("users.show", ":id") }}'.replace(':id', userId), {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data) {
                            document.getElementById('editUserId').value = userId;
                            document.getElementById('editUserName').value = data.name;
                            document.getElementById('editUserEmail').value = data.email;
                            document.getElementById('editUserHospital').value = data.hospital_id || '';
                            document.getElementById('editUserRole').value = data.role_id || '';
                            document.getElementById('editUserForm').action = '{{ route("users.update", ":id") }}'.replace(':id', userId);
                            document.getElementById('editUserModal').classList.remove('hidden');
                        } else {
                            alert('User not found.');
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching user:', error);
                        alert('An error occurred while fetching user data.');
                    });
            }

            function closeEditUserModal() {
                document.getElementById('editUserModal').classList.add('hidden');
                document.getElementById('editUserError').classList.add('hidden');
                document.getElementById('editUserForm').reset();
            }

            async function fetchUsers() {
                try {
                    const response = await fetch('{{ route("users.index") }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    const data = await response.json();
                    if (response.ok) {
                        const tableBody = document.getElementById('usersTable');
                        tableBody.innerHTML = '';
                        data.forEach(user => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">${user.name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">${user.email}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">${user.hospital ? user.hospital.name : 'N/A'}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">${user.role ? user.role.name : 'N/A'}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button onclick="openEditUserModal(${user.id})" class="text-primary hover:underline">Edit</button>
                                    <button onclick="deleteUser(${user.id})" class="text-red-600 hover:underline ml-4">Delete</button>
                                </td>
                            `;
                            tableBody.appendChild(row);
                        });
                    } else {
                        console.error('Failed to fetch users:', data.message);
                        alert('Failed to fetch users: ' + (data.message || 'Unknown error'));
                    }
                } catch (error) {
                    console.error('Error fetching users:', error);
                    alert('An error occurred while fetching users.');
                }
            }

            async function deleteUser(userId) {
                if (confirm('Are you sure you want to delete this user?')) {
                    try {
                        const response = await fetch('{{ route("users.destroy", ":id") }}'.replace(':id', userId), {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });
                        const data = await response.json();
                        if (response.ok) {
                            alert(data.message || 'User deleted successfully!');
                            fetchUsers();
                        } else {
                            alert(data.message || 'Failed to delete user.');
                        }
                    } catch (error) {
                        alert('An error occurred. Please try again.');
                    }
                }
            }

            // Handle Create User Form Submission
            document.getElementById('createUserForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const form = e.target;
                const formData = new FormData(form);
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    const data = await response.json();
                    if (response.ok) {
                        alert(data.message || 'User created successfully!');
                        closeCreateUserModal();
                        fetchUsers();
                    } else {
                        document.getElementById('createUserError').classList.remove('hidden');
                        document.getElementById('createUserError').textContent = data.message || 'Failed to create user.';
                    }
                } catch (error) {
                    document.getElementById('createUserError').classList.remove('hidden');
                    document.getElementById('createUserError').textContent = 'An error occurred. Please try again.';
                }
            });

            // Handle Edit User Form Submission
            document.getElementById('editUserForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const form = e.target;
                const formData = new FormData(form);
                try {
                    const response = await fetch(form.action, {
                        method: 'POST', // Use POST with _method=PUT for web routes
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    const data = await response.json();
                    if (response.ok) {
                        alert(data.message || 'User updated successfully!');
                        closeEditUserModal();
                        fetchUsers();
                    } else {
                        document.getElementById('editUserError').classList.remove('hidden');
                        document.getElementById('editUserError').textContent = data.message || 'Failed to update user.';
                    }
                } catch (error) {
                    document.getElementById('editUserError').classList.remove('hidden');
                    document.getElementById('editUserError').textContent = 'An error occurred. Please try again.';
                }
            });

            // Initial fetch for users
            fetchUsers();
        @endif

        // Handle Logout Form Submission
        document.querySelectorAll('#logout-form, #sidebar-logout-form').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                try {
                    const response = await fetch('{{ route("logout") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    const data = await response.json();
                    if (response.ok) {
                        window.location.href = '/login';
                    } else {
                        alert(data.message || 'Failed to log out.');
                    }
                } catch (error) {
                    alert('An error occurred during logout.');
                }
            });
        });
    </script>
</body>

</html>