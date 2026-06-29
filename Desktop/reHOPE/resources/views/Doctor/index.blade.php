<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - REHOPE</title>
    @vite(['resources/css/Doctor.css', 'resources/js/Doctor.js'])

    {{--    <link rel="stylesheet" href="Doctor Dashboard.css">--}}
{{--    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">--}}
</head>
<body>
<!-- Header/Navigation Bar -->
<header class="header">
    <div class="nav-container">
        <div class="logo">
            <img src="img/img8.jpg" alt="REHOPE Logo" class="logo-image">
            <span class="logo-text">reHOPE</span>
        </div>
        <nav class="nav-links">
            <a href="{{ Route('welcome') }}" class="nav-link active">Home</a>
            <a href="{{Route('Prosthetics')}}" class="nav-link">Prosthetics</a>
            <a href="{{ Route('stories') }}" class="nav-link">Stories</a>
            <a href="mailto:rehope.20gmail.com" class="nav-link">Support</a>

        </nav>
        <div id="notifications-container" class="notifications-container"></div>

        <script>
            window.eventsNotifications = @json($eventsForNotifications ?? []);
        </script>

        <div class="user-profile" >

        <!-- Settings Dropdown -->
        <div class="hidden sm:flex sm:items-center sm:ml-6" >
        <x-dropdown align="right" width="48">
        <x-slot name="trigger">
        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
        <div>{{ Auth::user()->name }}</div>
        <div class="ml-1">
        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
        </div>
        </button>
        </x-slot>
        <x-slot name="content">
        <x-dropdown-link :href="route('profile.edit')">
        {{ __('Profile') }}
        </x-dropdown-link>
        <!-- Authentication -->
        <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-dropdown-link :href="route('logout')"
        onclick="event.preventDefault();
        this.closest('form').submit();">
        {{ __('Log Out') }}
        </x-dropdown-link>
        </form>
        </x-slot>
        </x-dropdown>
        </div>
</div>

    </div>

</header>

<!-- Main Content -->
<main class="main-content">
    <!-- Dashboard Title -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">Doctor Dashboard</h1>
        <p class="dashboard-subtitle">manage and review patient requests and medical records efficiently</p>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
        <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Search">
        </div>
        <div class="filter-container">
            <select class="filter-select">
                <option>Status</option>
                <option>Pending</option>
                <option>Approved</option>
                <option>Rejected</option>
            </select>
            <i class="fas fa-chevron-down filter-icon"></i>
        </div>
        <div class="filter-container">
            <select class="filter-select">
                <option>Limb</option>
                <option>Left Leg</option>
                <option>Right Leg</option>
                <option>Left Arm</option>
                <option>Right Arm</option>
            </select>
            <i class="fas fa-chevron-down filter-icon"></i>
        </div>
    </div>
    @if (session('success'))
        <div class="popup-message success">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="popup-message error">
            <p>{{ session('error') }}</p>
        </div>
    @endif
    <!-- Patient Requests Section -->
    <section class="patient-requests">
        <h2 class="section-title">Patient Requests</h2>
        <div class="table-container">
            <table class="requests-table">
                <thead>
                <tr>
                    <th>Patient</th>
                    <th>Limb Type</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Has Chronic Disease</th>
                    <th>Actions</th>
                </tr>
                </thead>

                @foreach($patients as $patient)
                <tbody>

                <tr>
                    <td>{{ $patient->user->name }}</td>
                    <td>    @foreach($patient->prosthetics as $prosthetic)
                            {{ $patient->prosthetics->first()?->limb_type ?? '—'}}
                        @endforeach</td>
                    <td>{{ $patient->user->email }}</td>
                    <td> @if($patient->status == 'Pending')
                            <span class="status-badge status-pending">Pending</span>
                        @elseif($patient->status == 'Approved')
                            <span class="status-badge status-approved">Approved</span>
                        @elseif($patient->status == 'Rejected')
                            <span class="status-badge status-rejected">Rejected</span>
                        @endif</td>
                          <td>{{$patient->has_disease}}</td>
                    <td class="actions">
{{--                        <a href="#" class="action-link">View</a>--}}
                        <form action="{{ route('patients.approve', $patient->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="action-link" style="border:none; background:none; color:green;">Approve</button>
                        </form>
                        <form action="{{ route('patients.reject', $patient->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="action-link" style="border:none; background:none; color:red;">Reject</button>
                        </form>                 </td>

                @endforeach

                </tbody>
            </table>
        </div>


    </section>

    <!-- Patient Records Section -->
    <section class="patient-records">
        <h2 class="section-title">Patient Records</h2>
        @foreach($patients as $patient)
        <div class="records-grid">
            <div class="record-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3 class="patient-name">{{ $patient->user->name }}</h3>
                </div>
                <div class="card-content">
                    <p class="patient-age">Age: {{ $patient->age  }}</p>
                    <p class="last-visit">Last Visit:{{ $patient->last_visit ? $patient->last_visit->diffForHumans() : 'No visits yet' }}</p>
                    @php
                        $documents = $patient->documents->map(function($doc) {
                            return [
                                'description' => $doc->description,
                                'file_path' => $doc->file_path
                            ];
                        });
                    @endphp
                    <button class="view-record-btn"
                            data-name="{{ $patient->user->name }}"
                            data-documents='@json($documents)'>
                        View Record
                    </button>
                </div>
            </div>

        </div>
            @endforeach
    </section>
    <!-- Modal -->
    <div id="recordModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
     background:rgba(0,0,0,0.5); z-index:1000; overflow:auto;">
        <div class="modal-content"
             style="background:#fff; padding:20px; border-radius:10px; max-width:600px; margin:50px auto; position:relative;">
            <span class="close-btn" style="position:absolute; top:10px; right:15px; cursor:pointer;">&times;</span>
            <h3 id="modal-title"></h3>
            <div id="modal-body"></div>
        </div>
    </div>
</main>

<script src="Doctor Dashboard.js"></script>
</body>
</html>
