<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production Management - Work Logs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-gray-800">Production Management</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        <a href="{{ route('admin.tickets') }}" class="text-gray-600 hover:text-gray-900">Tickets</a>
                        <a href="{{ route('admin.work-logs') }}" class="text-blue-600 font-medium">Work Logs</a>
                        <a href="{{ route('admin.users') }}" class="text-gray-600 hover:text-gray-900">Users</a>
                        <a href="{{ route('logout') }}" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto py-6 px-4">
            <div class="mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900">Work Logs Management</h2>
                        <p class="text-gray-600">Track and manage work logs</p>
                    </div>
                    <button onclick="openCreateModal()" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Create New Work Log
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow mb-6 p-4">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                        <select id="userFilter" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <option value="">All Users</option>
                            @if(isset($users))
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->full_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ticket</label>
                        <select id="ticketFilter" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <option value="">All Tickets</option>
                            @if(isset($tickets))
                                @foreach($tickets as $ticket)
                                    <option value="{{ $ticket->id }}">#{{ $ticket->id }} - {{ $ticket->subject }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select id="categoryFilter" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <option value="">All Categories</option>
                            @if(isset($categories))
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="statusFilter" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button onclick="applyFilters()" class="w-full bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Work Logs Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Work Logs</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ticket</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @if(isset($work_logs) && count($work_logs) > 0)
                                @foreach($work_logs as $workLog)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            #{{ $workLog->id }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $workLog->user->full_name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <a href="#" class="text-blue-600 hover:text-blue-900">#{{ $workLog->ticket->id }}</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $workLog->work_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $workLog->hours_worked }}h
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $workLog->category->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                                @if($workLog->is_approved) bg-green-100 text-green-800
                                                @elseif($workLog->is_rejected) bg-red-100 text-red-800
                                                @else bg-yellow-100 text-yellow-800
                                                @endif">
                                                @if($workLog->is_approved) Approved
                                                @elseif($workLog->is_rejected) Rejected
                                                @else Pending
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewWorkLog({{ $workLog->id }})" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                            @if(!$workLog->is_approved && !$workLog->is_rejected)
                                                <button onclick="approveWorkLog({{ $workLog->id }})" class="text-green-600 hover:text-green-900 mr-3">Approve</button>
                                                <button onclick="rejectWorkLog({{ $workLog->id }})" class="text-red-600 hover:text-red-900 mr-3">Reject</button>
                                            @endif
                                            <button onclick="editWorkLog({{ $workLog->id }})" class="text-yellow-600 hover:text-yellow-900 mr-3">Edit</button>
                                            <button onclick="deleteWorkLog({{ $workLog->id }})" class="text-red-600 hover:text-red-900">Delete</button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">No work logs found</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if(isset($work_logs) && $work_logs->hasPages())
                <div class="mt-6">
                    {{ $work_logs->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Create/Edit Work Log Modal -->
    <div id="workLogModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Create New Work Log</h3>
                </div>
                <form id="workLogForm" class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                            <select id="user_id" name="user_id" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                                @if(isset($users))
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->full_name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ticket</label>
                            <select id="ticket_id" name="ticket_id" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                                <option value="">Select Ticket</option>
                                @if(isset($tickets))
                                    @foreach($tickets as $ticket)
                                        <option value="{{ $ticket->id }}">#{{ $ticket->id }} - {{ $ticket->subject }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Site</label>
                            <select id="site_id" name="site_id" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                                <option value="">Select Site</option>
                                @if(isset($sites))
                                    @foreach($sites as $site)
                                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select id="category_id" name="category_id" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                                @if(isset($categories))
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Work Date</label>
                            <input type="date" id="work_date" name="work_date" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hours Worked</label>
                            <input type="number" id="hours_worked" name="hours_worked" step="0.5" min="0" max="24" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2" required></textarea>
                    </div>
                    <div class="mt-4">
                        <label class="flex items-center">
                            <input type="checkbox" id="is_billable" name="is_billable" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Billable</span>
                        </label>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                            Save Work Log
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Create New Work Log';
            document.getElementById('workLogForm').reset();
            document.getElementById('workLogModal').classList.remove('hidden');
        }

        function editWorkLog(id) {
            // Implementation for editing work log
            console.log('Edit work log:', id);
        }

        function viewWorkLog(id) {
            // Implementation for viewing work log
            console.log('View work log:', id);
        }

        function approveWorkLog(id) {
            if (confirm('Are you sure you want to approve this work log?')) {
                // Implementation for approving work log
                console.log('Approve work log:', id);
            }
        }

        function rejectWorkLog(id) {
            if (confirm('Are you sure you want to reject this work log?')) {
                // Implementation for rejecting work log
                console.log('Reject work log:', id);
            }
        }

        function deleteWorkLog(id) {
            if (confirm('Are you sure you want to delete this work log?')) {
                // Implementation for deleting work log
                console.log('Delete work log:', id);
            }
        }

        function closeModal() {
            document.getElementById('workLogModal').classList.add('hidden');
        }

        function applyFilters() {
            // Implementation for applying filters
            console.log('Apply filters');
        }

        // Close modal when clicking outside
        document.getElementById('workLogModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
