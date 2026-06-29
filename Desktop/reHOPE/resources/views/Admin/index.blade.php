<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reHOPE - Admin Dashboard</title>
    @vite(['resources/css/Admin.css','resources/js//Admin.js'])

</head>
<body>
<!-- Top navigation reused from main site -->
<nav class="navbar">
    <div class="logo">
        <img src="img/img8.jpg" alt="reHOPE" class="logo-img">
        <span>reHOPE</span>
    </div>
    <div class="nav-links">
        <a href="{{ Route('welcome') }}" class="nav-link active">Home</a>
        <a href="{{Route('Prosthetics')}}" class="nav-link">Prosthetics</a>
        <a href="{{ Route('stories') }}" class="nav-link">Stories</a>
        <a href="mailto:rehope.20gmail.com" class="nav-link">Support</a>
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
</nav>

<main class="admin-wrapper">
    <header class="admin-header">
        <h1>Admin Dashboard</h1>
        <p>Here you can manage all the content and data across the entire website.</p>
    </header>

    <!-- Users table -->
    <section class="admin-section">
        <h2>Users</h2>
        <div class="card">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>email</th>
                    <th>Type</th>
                    <th>Action</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>{{$user->role}}</td>
                  <td>  <form action="{{ route('admin.users.remove', $user->id) }}" method="POST" style="display:inline;">
                        @csrf
                          @method('DELETE')
                        <button type="submit" class="link-remove" >
                            Remove
                        </button>
                    </form></td>
                    @if($user->status === 'inactive')
                        <td><span class="badge badge-removed">Inactive</span></td>
                    @else
                        <td><span class="badge badge-active">Active</span></td>
                    @endif



                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <section class="admin-grid">
        <!-- Prosthetics -->
        <div class="admin-section">
{{-- Add Prosthetic--}}
    <h1 class="title"> Add Prosthetic</h1>
    <div class="container">
        <div class="card">
            <form class="form"
                  method="POST"
                  action="{{ url('/admin/prosthetics') }}"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group" id="name-group">
                    <label for="name">Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           placeholder="Name"
                           required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description"
                              name="description"
                              placeholder="Description"
                              rows="4"
                              required></textarea>
                </div>

                <div class="form-group">
                    <label for="specs">One spec per line</label>
                    <textarea id="specs"
                              name="specs"
                              placeholder="One spec per line"
                              rows="3"
                              required></textarea>
                </div>

                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type" required>
                        <option value="hand">Hand</option>
                        <option value="finger">Finger</option>
                        <option value="leg">Leg</option>
                        <option value="foot">Foot</option>
                    </select>
                </div>

                <div class="form-group">
                    <div class="file-upload-wrapper">
                        <input type="file"
                               id="image"
                               name="image"
                               class="file-input"
                               required>

                        <label for="image" class="file-label">Choose File</label>
                        <span class="file-name">No file chosen</span>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    Add Prosthetic
                </button>
            </form>
        </div>
    </div>




    <!-- Events -->
    <div class="admin-section">
        <h2>Events</h2>
        <div class="card">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>proposed_by</th>

                    <th>Name</th>
                    <th>Action</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                @foreach($events as $event)
                    <tr>
                        <td>{{$event->user->name}}</td>

                        <td>{{ $event->title }}</td>

                        <td class="table-actions">

                            @if($event->status == 'pending')

                                {{-- Reject --}}
                                <form action="{{ route('admin.events.reject', $event->id) }}"
                                      method="POST"
                                      style="display:inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="link-remove"
                                            onclick="return confirm('Reject this event?')">
                                        Reject
                                    </button>
                                </form>

                                {{-- Approve --}}
                                <form action="{{ route('admin.events.approve', $event->id) }}"
                                      method="POST"
                                      style="display:inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="link-edit"
                                            onclick="return confirm('Approve this event?')">
                                        Approve
                                    </button>
                                </form>

                            @else
                                <span class="text-muted">Action completed</span>
                            @endif

                        </td>

                        <td>
        <span class="
            {{ $event->status == 'approved' ? 'badge-active' : '' }}
            {{ $event->status == 'rejected' ? 'badge-rejected' : '' }}
            {{ $event->status == 'pending' ? 'badge-pending' : '' }}
        ">
            {{ ucfirst($event->status) }}
        </span>
                        </td>
                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>
    </div>
        </div>
    </section>

{{--  Prosthetic Parts  --}}
    <div class="admin-section">
        <h2>Prosthetic Parts</h2>

        <div class="card">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($prostheticParts as $part)
                    <tr>
                        <td>{{ $part->name }}</td>
                        <td>{{ ucfirst($part->type) }}</td>
                        <td class="table-actions">

                            {{-- Edit --}}
{{--                            <a href="{{ route('admin.prosthetics.edit', $part->id) }}"--}}
{{--                               class="link-edit">--}}
{{--                                Edit--}}
{{--                            </a>--}}

                            {{-- Delete --}}
                            <form action="admin/prosthetics/{{ $part->id }}"
                                  method="POST"
                                  style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="link-remove"
                                        onclick="return confirm('Delete this prosthetic?')">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>


    </section>
</main>

{{--<script src="Admin.js"></script>--}}
</body>
</html>

