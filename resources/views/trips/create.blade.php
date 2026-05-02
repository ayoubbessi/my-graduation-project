<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('إضافة رحلة جديدة') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('trips.store') }}" method="POST" class="space-y-6">
                    @csrf
                    @php
                        $cities = ['أدرار', 'الشلف', 'الأغواط', 'أم البواقي', 'باتنة', 'بجاية', 'بسكرة', 'بشار', 'البليدة', 'البويرة', 'تمنراست', 'تبسة', 'تلمسان', 'تيارت', 'تيزي وزو', 'الجزائر', 'الجلفة', 'جيجل', 'سطيف', 'سعيدة', 'سكيكدة', 'سيدي بلعباس', 'عنابة', 'قالمة', 'قسنطينة', 'المدية', 'مستغانم', 'المسيلة', 'معسكر', 'ورقلة', 'وهران', 'البيض', 'إليزي', 'برج بوعريريج', 'بومرداس', 'الطارف', 'تندوف', 'تسمسيلت', 'الوادي', 'خنشلة', 'سوق أهراس', 'تيبازة', 'ميلة', 'عين الدفلى', 'النعامة', 'عين تموشنت', 'غرداية', 'غليزان'];
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="origin" class="block text-sm font-medium text-gray-700">نقطة الانطلاق</label>
                            <select name="origin" id="origin" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">اختر مدينة الانطلاق</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city }}" {{ old('origin') == $city ? 'selected' : '' }}>{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="destination" class="block text-sm font-medium text-gray-700">نقطة الوصول</label>
                            <select name="destination" id="destination" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">اختر مدينة الوصول</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city }}" {{ old('destination') == $city ? 'selected' : '' }}>{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="departure_time" class="block text-sm font-medium text-gray-700">وقت الانطلاق</label>
                            <input type="datetime-local" name="departure_time" id="departure_time" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label for="available_seats" class="block text-sm font-medium text-gray-700">عدد المقاعد المتاحة</label>
                            <input type="number" name="available_seats" id="available_seats" min="1" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700">السعر (اختياري)</label>
                            <input type="number" step="0.01" name="price" id="price" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">وصف إضافي</label>
                        <textarea name="description" id="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="flex items-center">
                            <input type="hidden" name="allows_packages" value="0">
                            <input type="checkbox" name="allows_packages" id="allows_packages" value="1" class="h-5 w-5 text-blue-600 border-gray-300 rounded" {{ old('allows_packages') ? 'checked' : '' }}>
                            <label for="allows_packages" class="mr-3 block text-md font-bold text-gray-900">أقبل نقل البضائع والطرود</label>
                        </div>
                        <div id="package_price_container" class="{{ old('allows_packages') ? '' : 'hidden' }}">
                            <label for="package_price" class="block text-sm font-medium text-gray-700">سعر نقل الطرد (اختياري)</label>
                            <input type="number" step="0.01" name="package_price" id="package_price" value="{{ old('package_price') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">نشر الرحلة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const allowsPackagesCheckbox = document.getElementById('allows_packages');
            const packagePriceContainer = document.getElementById('package_price_container');

            allowsPackagesCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    packagePriceContainer.classList.remove('hidden');
                } else {
                    packagePriceContainer.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>
