<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - REHOPE</title>
    @vite(['resources/css/Company.css', 'resources/js/Company.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>

<body>
<!-- Header -->
<header class="header">
    <div class="header-content">
        <div class="logo">
            <img src="img/img8.jpg" alt="REHOPE Logo" class="logo-image">
            <span class="logo-text">reHOPE</span>
        </div>
        <div class="header-right">
            <nav class="nav-links">
                <a href="{{ Route('welcome') }}" class="nav-link active">Home</a>
                <a href="{{Route('Prosthetics')}}" class="nav-link">Prosthetics</a>
                <a href="{{ Route('stories') }}" class="nav-link">Stories</a>
                <a href="mailto:rehope.20gmail.com" class="nav-link">Support</a>
            </nav>
            <div class="deliver-section">
                <span class="deliver-text"></span>
            </div>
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
</header>

<!-- Main Content -->
<div class="main-container">
    <div class="content-area">
        <!-- Title Section -->
        <div class="title-section">
            <h1 class="main-title">Company Dashboard</h1>
            <p class="subtitle">Manage and publish your charity events and prosthetic donations easily.</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search" class="search-input">
            </div>
            <div class="filter-dropdown">
                <select class="filter-select">
                    <option>Type</option>
                    <option>Event</option>
                    <option>Donation</option>
                </select>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="filter-dropdown">
                <select class="filter-select">
                    <option>Status</option>
                    <option>Pending</option>
                    <option>Approved</option>
                    <option>Rejected</option>
                </select>
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>

        <!-- My Events Section -->
        <div class="events-section">
            <h2 class="section-title">My Events</h2>
            <div class="table-container">
                <table class="events-table">
                    <thead>
                    <tr>
{{--                        <th>proposed_by</th>--}}
                        <th>Title</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
{{--                        <th>Actions</th>--}}
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($events as $event)
                    <tr>
{{--                        <td>{{$event->user->name}}</td>--}}
                        <td>{{$event->title}}</td>
                        <td>{{$event->type}}</td>
                        <td>{{$event->event_time}}</td>
                        <td> @if($event->status == 'pending')
                                <span class="status-badge pending">Pending</span>
                            @elseif($event->status == 'approved')
                                <span class="status-badge approved">Approved</span>
                            @elseif($event->status == 'rejected')
                                <span class="status-badge rejected">Rejected</span>
                            @endif</td>
{{--                        <td class="actions">--}}
{{--                            <a href="#" class="action-link">View</a>--}}
{{--                            <a href="#" class="action-link">Edit</a>--}}
{{--                        </td>--}}
                    </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-section">
            <h3 class="sidebar-title">Recent Posts</h3>
            <div class="recent-posts">
                @foreach($events->take(5) as $event)
                    <div class="post-item">
                        <div class="post-image"></div>
                        <div class="post-content">
                            <span class="post-text">{{ $event->title }}</span>

                            @if($event->status == 'pending')
                                <span class="status-badge pending">Pending</span>
                            @elseif($event->status == 'approved')
                                <span class="status-badge approved">Approved</span>
                            @elseif($event->status == 'rejected')
                                <span class="status-badge rejected">Rejected</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

      <br>
        <button class="add-post-btn">Add New Post</button>
    </div>
</div>

    <div id="postModal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <h2>Add New Post</h2>

            <label>Title:</label>
            <input type="text" id="postTitle" placeholder="Enter Title">

            <label>Type:</label>
            <select id="postType">
                <option value="Event">Event</option>
                <option value="Donation">Donation</option>
            </select>
            <label>Date:</label>
            <input type="datetime-local" id="postDate">
<br>
            <div id="errorMessage" class="error-message" style="display:none;">
                <!-- error text here -->
            </div>
            <div class="modal-actions">
                <button id="cancelModal">Cancel</button>
                <button id="savePost">Save</button>
            </div>
        </div>
    </div>
</div>
</body>
</html>
