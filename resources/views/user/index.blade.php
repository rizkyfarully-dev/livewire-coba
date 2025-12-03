<x-layouts.app :title="__('Users')">

    <h1 class="text-2xl font-semibold mb-6">Data User</h1>

    <div class="overflow-x-auto rounded-xl border border-gray-700 bg-gray-800">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300 uppercase tracking-wide">
                        No
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300 uppercase tracking-wide">
                        Nama
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300 uppercase tracking-wide">
                        Email
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300 uppercase tracking-wide">
                        Role
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300 uppercase tracking-wide">
                        Action
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700">
                @foreach ($users as $user)
                    <tr class="hover:bg-gray-700/50 transition">
                        <td class="px-6 py-4 text-gray-200 text-sm">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4 text-gray-200 text-sm">
                            {{ $user->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-200 text-sm">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                                        @if($user->role_name == 'admin') bg-red-500/20 text-red-300
                                                        @elseif($user->role_name == 'manager') bg-blue-500/20 text-blue-300
                                                        @else bg-green-500/20 text-green-300
                                                        @endif">
                                {{ $user->role_name ?? ($user->role->name ?? '-') }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <a href="" class="text-blue-400 hover:text-blue-300 font-medium mr-3">
                                Edit
                            </a>
                            <a href="" class="text-red-400 hover:text-red-300 font-medium">
                                Delete
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-layouts.app>