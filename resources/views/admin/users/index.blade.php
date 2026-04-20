<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">إدارة المستخدمين</h2>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded">العودة للرئيسية</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="text-right px-4 py-2">الاسم</th>
                            <th class="text-right px-4 py-2">البريد</th>
                            <th class="text-right px-4 py-2">الدور</th>
                            <th class="text-center px-4 py-2">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="px-4 py-2 border-t">{{ $user->name }}</td>
                            <td class="px-4 py-2 border-t">{{ $user->email }}</td>
                            <td class="px-4 py-2 border-t">{{ $user->role }}</td>
                            <td class="px-4 py-2 border-t text-center">
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 font-bold">حذف</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
