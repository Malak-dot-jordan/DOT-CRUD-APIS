<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Medical Profile - REHOPE</title>
    @vite(['resources/css/Patient.css', 'resources/js/Patient.js'])
</head>
<body>
<!-- Header -->
<header class="header">
    <div class="header-content">
        <div class="logo">
            <img src="img/img8.jpg" alt="REHOPE Logo" class="logo-image">
            <span class="logo-text">REHOPE</span>
        </div>
        <div class="header-right">
            <nav class="nav-links">
                <a href="{{ Route('welcome') }}" class="nav-link active">Home</a>
                <a href="{{Route('Prosthetics')}}" class="nav-link">Prosthetics</a>
                <a href="{{ Route('stories') }}" class="nav-link">Stories</a>
                <a href="mailto:rehope.20gmail.com" class="nav-link">Support</a>
            </nav>
            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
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
        </div>
    </div>
</header>

<!-- Main Content -->
<div class="main-container">
    <div class="content-area">
        <!-- Title Section -->
        <div class="title-section">
            <h1 class="main-title">Complete Your Medical Profile.</h1>
            <p class="subtitle">Provide Your medical information to help your doctors assess your condition.</p>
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



        <!-- Form Section -->
        <form action="{{ route('patient.store') }}" method="POST">
            @csrf
            <div class="form-section">
                <div class="form-fields">
                    <div class="form-field">
                        <label>Age:</label>
                        <input type="number" class="form-input" placeholder="enter your age" name="age" >
                    </div>

                    <div class="form-field">
                        <label>Gender:</label>
                        <select class="form-select" name="gender" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label>Chronic Disease:</label>
                        <select class="form-select" name="has_disease" required>
                            <option value="">Select</option>
                            <option value="no">no</option>
                            <option value="yes">yes</option>
                        </select>
                    </div>
{{--                    <div class="form-field">--}}
{{--                        <label>Chronic Disease:</label>--}}
{{--                        <input type="text" class="form-input" name="has_disease" placeholder="Enter if you have any chronic disease">--}}
{{--                    </div>--}}
                </div>

                <div class="container">
                    <!-- صورة المجسم -->
                    <div class="body-container">
                        <img src="img/a78b2291-d462-43f3-a9cc-cc12b9ca8da7.jfif" alt="Body Image" class="body-image">
                    </div>

                    <!-- صندوق الاختيار -->
                    <select name="limb_number" id="limb_number" class="form-control" onchange="updateLimbType()" >
                        <option value="">Select</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                    </select>

                    <input type="hidden" name="limb_type" id="limb_type">
                </div>



                <button type="submit" class="save-btn">Save</button>
            </div>
        </form>

    <div class="bottom-sections">
        <!-- My Requests Section -->
        <div class="requests-section">
            <h2 class="section-title">My Requests</h2>
            <div class="table-container">
                <table class="requests-table">
                    <thead>
                    <tr>
                        <th>Request Type</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                        @foreach($patients->prosthetics as $prosthetic)
                    <tbody>
                    <tr>
                        <td>{{ $prosthetic->limb_type }}</td>
                        <td>{{ $prosthetic->created_at->format('d M Y') }}</td>
{{--                        <td>{{ ucfirst($prosthetic->status) }}</td>--}}
                        <td>@if($prosthetic->patient->status == 'Pending')
                                <span class="status-badge status-pending">Pending</span>
                            @elseif($prosthetic->patient->status == 'Approved')
                                <span class="status-badge status-approved">Approved</span>
                            @elseif($prosthetic->patient->status == 'Rejected')
                                <span class="status-badge status-rejected">Rejected</span>
                            @endif</td>
                        <td class="actions">
                            <a href="#" class="action-link" onclick="openUploadModal({{ $prosthetic->patient_id }})">Upload</a>
                        </td>

                    </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>

        <!-- Doctor List Section -->
        <div class="doctor-section">
            <h2 class="section-title">Doctor List</h2>
            <div class="table-container">
                <table class="requests-table">
                    <thead>
                    <tr>
                        <th>DR.Name</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    @foreach($doctors as $doctor)

                    <tbody>
                    <tr>

                        <td>Dr.{{ $doctor->user->name }}</td>
                        <td><span class="status-badge available">Available</span></td>
                    </tr>
                    </tbody>
                        @endforeach
                </table>
            </div>
        </div>
    </div>
</div>
    <div id="uploadModal" style="display:none;" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeUploadModal()">&times;</span>

            <form action="{{ route('patient.documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="modal_patient_id" name="patient_id">

                <label>Choose File:</label>
                <input type="file" name="file_path" required>

                <label>Description:</label>
                <textarea name="description"></textarea>

                <button type="submit" class="save-btn">Upload</button>
            </form>
        </div>
    </div>

<script src="complete your.js"></script>
<script>
    function updateLimbType() {
        const limbMap = {
            1: 'Right Arm',
            2: 'Right Hand',
            3: ' Left Arm',
            4: 'Left Hand',
            5: 'Right Leg',
            6: 'Left Leg',
            7: 'Right Foot',
            8: 'Left Foot'
        };

        const number = document.getElementById('limb_number').value;
        document.getElementById('limb_type').value = limbMap[number] || '';
    }
    function openUploadModal(patientId) {
        document.getElementById('modal_patient_id').value = patientId;
        document.getElementById('uploadModal').style.display = 'block';
    }

    function closeUploadModal() {
        document.getElementById('uploadModal').style.display = 'none';
    }
</script>

</body>
</html>
