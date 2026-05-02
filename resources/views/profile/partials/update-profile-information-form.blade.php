<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="flex items-center space-x-6 mb-6" dir="rtl">
            <div class="shrink-0 ml-6">
                @if($user->avatar)
                    <img class="h-24 w-24 object-cover rounded-full shadow-md" src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" />
                @else
                    <div class="h-24 w-24 bg-gray-200 rounded-full flex items-center justify-center shadow-md">
                        <span class="text-gray-500 font-bold text-2xl">{{ mb_substr($user->name, 0, 1) }}</span>
                    </div>
                @endif
            </div>
            <label class="block">
                <span class="sr-only">اختر صورة</span>
                <input type="file" name="avatar" accept="image/*" class="block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-blue-50 file:text-blue-700
                    hover:file:bg-blue-100
                "/>
            </label>
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="phone_number" value="رقم الهاتف" />
            <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full" :value="old('phone_number', $user->phone_number)" placeholder="مثال: 0555123456" />
            <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
        </div>

        <div>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        @if($user->role === 'driver')
            <div class="pt-6 border-t border-gray-200 mt-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">🚗 تفاصيل السيارة (للسائقين فقط)</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" dir="rtl">
                    <div>
                        <x-input-label for="car_model" value="نوع السيارة (مثال: Peugeot 208)" />
                        <x-text-input id="car_model" name="car_model" type="text" class="mt-1 block w-full" :value="old('car_model', $user->car_model)" placeholder="أدخل نوع السيارة" />
                        <x-input-error class="mt-2" :messages="$errors->get('car_model')" />
                    </div>

                    <div>
                        <x-input-label for="car_color" value="لون السيارة" />
                        <x-text-input id="car_color" name="car_color" type="text" class="mt-1 block w-full" :value="old('car_color', $user->car_color)" placeholder="أدخل لون السيارة" />
                        <x-input-error class="mt-2" :messages="$errors->get('car_color')" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="license_plate" value="رقم لوحة السيارة (الماتريكول)" />
                        <x-text-input id="license_plate" name="license_plate" type="text" class="mt-1 block w-full bg-yellow-50 font-mono text-center tracking-widest text-lg border-gray-400" :value="old('license_plate', $user->license_plate)" placeholder="12345 123 16" dir="ltr" />
                        <x-input-error class="mt-2" :messages="$errors->get('license_plate')" />
                        <p class="text-xs text-gray-500 mt-1">يساعد هذا الراكب في التعرف على سيارتك بسهولة في نقطة اللقاء.</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
