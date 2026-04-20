<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">إدارة الحجوزات</h2>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded">العودة للرئيسية</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="text-right px-4 py-2">الراكب</th>
                            <th class="text-right px-4 py-2">الرحلة</th>
                            <th class="text-right px-4 py-2">الحالة</th>
                            <th class="text-right px-4 py-2">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                        <tr>
                            <td class="px-4 py-2 border-t">{{ $booking->user->name }}</td>
                            <td class="px-4 py-2 border-t">{{ $booking->trip->origin }} ➔ {{ $booking->trip->destination }}</td>
                            <td class="px-4 py-2 border-t">
                                <span class="px-2 py-1 text-xs rounded-full {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="px-4 py-2 border-t">{{ $booking->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $bookings->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
