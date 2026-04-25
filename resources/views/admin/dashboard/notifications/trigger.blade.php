@extends('admin.layouts.app')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Notification Triggers</h2>

        <!-- FILTER -->
        <form method="GET">
            <select name="type" onchange="this.form.submit()"
                class="border px-3 py-2 rounded">
                <option value="all">All Types</option>
                <option value="behavioral" {{ request('type')=='behavioral' ? 'selected' : '' }}>Behavioral</option>
                <option value="promotional" {{ request('type')=='promotional' ? 'selected' : '' }}>Promotional</option>
            </select>
        </form>
    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="w-full">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Type</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Last Used</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>

            <tbody>
            @foreach($triggers as $item)
                <tr class="border-t hover:bg-gray-50 transition">

                    <!-- NAME -->
                    <td class="p-3 font-medium">{{ $item->name }}</td>

                    <!-- TYPE -->
                    <td class="p-3">
                        <span class="px-3 py-1 text-sm rounded-full
                            {{ $item->type == 'behavioral'
                                ? 'bg-blue-100 text-blue-600'
                                : 'bg-purple-100 text-purple-600' }}">
                            {{ ucfirst($item->type) }}
                        </span>
                    </td>

                    <!-- STATUS -->
                    <td class="p-3">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer"
                                {{ $item->status == 'active' ? 'checked' : '' }}
                                onchange="toggleStatus({{ $item->id }}, this)">

                            <div class="w-11 h-6 bg-gray-300 rounded-full peer
                                peer-checked:bg-green-500
                                after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                after:bg-white after:border after:rounded-full after:h-5 after:w-5
                                after:transition-all peer-checked:after:translate-x-full">
                            </div>
                        </label>
                    </td>

                    <!-- LAST USED -->
                    <td class="p-3 text-sm text-gray-600">
                        {{ $item->last_used }}
                    </td>

                    <!-- ACTIONS -->
                    <td class="p-3 flex items-center gap-3">

                     <!-- VIEW -->
<button onclick='viewData(@json($item))'
    class="text-blue-500 text-lg">👁</button>

<!-- EDIT -->
<button onclick='editData(@json($item))'
    class="text-green-500 text-lg">✏</button>

                        <!-- DELETE -->
                        <form method="POST"
                            action="{{ route('admin.notification-triggers.destroy',$item->id) }}"
                            onsubmit="return confirm('Delete this trigger?')">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-500 hover:text-red-700 text-lg">🗑</button>
                        </form>

                    </td>

                </tr>
            @endforeach
            </tbody>

        </table>
    </div>

</div>

<!-- ========================= -->
<!-- EDIT MODAL -->
<!-- ========================= -->
<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">

    <div class="bg-white p-6 w-[420px] rounded-2xl shadow-lg">

        <h3 class="text-xl font-semibold mb-4">Edit Trigger</h3>

        <form method="POST" action="{{ route('admin.notification-triggers.store') }}">
            @csrf

            <input type="hidden" name="id" id="id">

            <!-- NAME -->
            <label class="text-sm text-gray-500">Name</label>
            <input type="text" name="name" id="name"
                class="w-full border p-2 mb-3 rounded">

            <!-- TYPE -->
            <label class="text-sm text-gray-500">Type</label>
            <select name="type" id="type"
                class="w-full border p-2 mb-3 rounded">
                <option value="behavioral">Behavioral</option>
                <option value="promotional">Promotional</option>
            </select>

            <!-- STATUS -->
            <label class="text-sm text-gray-500">Status</label>
            <select name="status" id="status"
                class="w-full border p-2 mb-4 rounded">
                <option value="active">Active</option>
                <option value="disabled">Disabled</option>
            </select>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                    class="px-4 py-2 border rounded">
                    Cancel
                </button>

                <button class="bg-red-500 text-white px-4 py-2 rounded">
                    Save
                </button>
            </div>

        </form>

    </div>
</div>
<!-- ========================= -->
<!-- VIEW MODAL -->
<!-- ========================= -->
<div id="viewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">

    <div class="bg-white p-6 w-[520px] rounded-2xl shadow-lg">

        <h3 class="text-xl font-semibold mb-4">Trigger Details</h3>

        <div class="space-y-3 text-sm">

            <div class="flex justify-between">
                <span class="text-gray-500">Name</span>
                <span class="font-medium" id="v_name"></span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Type</span>
                <span id="v_type_badge"></span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Status</span>
                <span id="v_status_badge"></span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Last Used</span>
                <span id="v_last"></span>
            </div>

        </div>

        <div class="mt-6 text-right">
            <button onclick="closeView()"
                class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                Close
            </button>
        </div>

    </div>
</div>
<!-- ========================= -->
<!-- SCRIPT -->
<!-- ========================= -->

<script>

function toggleStatus(id, el){
    fetch('/admin/notification-triggers/toggle/' + id)
    .then(res => res.json())
    .then(data => {
        // Sync UI if needed
        if(data.status === 'active'){
            el.checked = true;
        } else {
            el.checked = false;
        }
    })
    .catch(() => {
        // revert if error
        el.checked = !el.checked;
    });
}

function editData(data){
    document.getElementById('modal').classList.remove('hidden');

    document.getElementById('id').value = data.id;
    document.getElementById('name').value = data.name;
    document.getElementById('type').value = data.type;
    document.getElementById('status').value = data.status; // ✅ FIXED
}

function viewData(data){
    document.getElementById('viewModal').classList.remove('hidden');

    document.getElementById('v_name').innerText = data.name;

    // TYPE BADGE
    document.getElementById('v_type_badge').innerHTML =
        data.type === 'behavioral'
        ? `<span class="px-2 py-1 text-xs bg-blue-100 text-blue-600 rounded-full">Behavioral</span>`
        : `<span class="px-2 py-1 text-xs bg-purple-100 text-purple-600 rounded-full">Promotional</span>`;

    // STATUS BADGE
    document.getElementById('v_status_badge').innerHTML =
        data.status === 'active'
        ? `<span class="px-2 py-1 text-xs bg-green-100 text-green-600 rounded-full">Active</span>`
        : `<span class="px-2 py-1 text-xs bg-gray-200 text-gray-600 rounded-full">Disabled</span>`;

    document.getElementById('v_last').innerText = data.last_used;
}

function closeModal(){
    document.getElementById('modal').classList.add('hidden');
}



function closeView(){
    document.getElementById('viewModal').classList.add('hidden');
}

</script>

@endsection