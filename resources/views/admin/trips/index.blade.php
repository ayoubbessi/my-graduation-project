<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">إدارة الرحلات</h2>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded">العودة للرئيسية</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="text-right px-4 py-2">السائق</th>
                            <th class="text-right px-4 py-2">من - إلى</th>
                            <th class="text-right px-4 py-2">المقاعد</th>
                            <th class="text-center px-4 py-2">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trips as $trip)
                        <tr>
                            <td class="px-4 py-2 border-t">{{ $trip->driver->name }}</td>
                            <td class="px-4 py-2 border-t">{{ $trip->origin }} ➔ {{ $trip->destination }}</td>
                            <td class="px-4 py-2 border-t">{{ $trip->available_seats }}</td>
                            <td class="px-4 py-2 border-t text-center">
                                <form action="{{ route('admin.trips.destroy', $trip) }}" method="POST" onsubmit="return confirm('هل تريد حذف الرحلة؟');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 font-bold">حذف الرحلة</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $trips->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
