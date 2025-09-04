<div class="relative">

    @php
        $view_height = 'h-[130vh]!';
    @endphp

    <img src="/images/homepage/about.png" class="{{ $view_height }} w-[100vw]! object-cover" />
    <div class="absolute inset-0">
        <div class="flex">
            <div class="flex-1"></div>
            <div class="lg:flex-1 md:flex-2 relative">
                <img src="/images/brand/curved-white.png"
                    class="{{ $view_height }} w-[100vw]! object-x-contain bg-white lg:bg-transparent md:bg-transparent" />
                <div class="absolute inset-0 flex flex-col justify-center items-center lg:pl-20 md:pl-20">
                    <div class="flex flex-col justify-center space-y-8 max-w-[400px]">
                        <div class="h-[{{ config('app.header_height') }}]!"></div>
                        <div class="flex flex-col items-center">
                            <img src="/images/brand-identity-colored.png"
                                class="w-[100px]! h-[100px]! object-contain" />
                            <h2 class="text-center text-xl">{{ trans('admin.sign_up') }}</h2>
                            <p class="text-center">{{ trans('admin.sign_up_manage_account') }}</p>

                            @if ($isStaffInvitation)
                                <div class="bg-pink-50 border border-pink-200 rounded-lg p-4 mb-6">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-pink-600" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 21.75 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.143a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.56a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-pink-800">
                                                {{ trans('admin.staff_invitation_complete_registration') }}
                                            </h3>
                                            <div class="mt-2 text-sm text-pink-700">
                                                <p>{{ trans('admin.staff_invitation_description') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <x-form.text-field placeholder="{{ trans('generic.type_here') }}"
                            label="{{ trans('generic.full_name') }}" wire:model='name' type="text" />
                        @if ($isStaffInvitation)
                            <div>
                                <x-form.text-field placeholder="{{ trans('generic.type_here') }}"
                                    label="{{ trans('generic.email') }}" type="email" wire:model='email' readonly
                                    style="background-color: #f9fafb; cursor: not-allowed;" />
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ trans('admin.email_prefilled_staff_invitation') }}
                                </p>
                            </div>
                        @else
                            <x-form.text-field placeholder="{{ trans('generic.type_here') }}"
                                label="{{ trans('generic.email') }}" type="email" wire:model='email' />
                        @endif
                        <x-form.text-field placeholder="{{ trans('generic.type_here') }}"
                            label="{{ trans('generic.password') }}" type="password" wire:model='password'
                            buttonLabel="{{ trans('generic.show') }}" buttonClass="toggle-password fill"
                            class="password-input" />
                        <x-form.text-field placeholder="{{ trans('generic.type_here') }}"
                            label="{{ trans('generic.confirm_password') }}" type="password"
                            wire:model='confirm_password' buttonLabel="{{ trans('generic.show') }}"
                            class="password-input" buttonClass="toggle-password fill" />

                        <script>
                            const togglePasswords = document.getElementsByClassName('toggle-password');
                            Array.from(togglePasswords).forEach((button, index) => {
                                button.addEventListener("click", function(element) {

                                    const passwordInputs = document.getElementsByClassName('password-input');
                                    let passwordInput = passwordInputs[index];

                                    const input = this.previousElementSibling; // Assuming the input is before the button
                                    if (passwordInput.type === 'password') {
                                        passwordInput.setAttribute('type', 'text');
                                        this.textContent = "{{ trans('generic.hide') }}"; // Change button text
                                    } else {
                                        passwordInput.setAttribute('type', 'password');
                                        this.textContent = "{{ trans('generic.show') }}"; // Change button text
                                    }
                                });
                            });
                        </script>

                        <p class="text-center text-sm">{{ trans('admin.terms_agreement') }}
                            <a target="_blank" href="https://www.nofaresorts.com/ver/tr/en-terms-conditions.html"
                                class="text-primary! font-bold">{{ trans('admin.terms_conditions_privacy') }}
                            </a>
                        </p>

                        @if ($isStaffInvitation)
                            <x-form.button label="{{ trans('admin.complete_staff_registration') }}"
                                buttonClass="fill w-full text-center justify-center" wire:click="register_account" />
                        @else
                            <x-form.button label="{{ trans('generic.register_your_account') }}"
                                buttonClass="fill w-full text-center justify-center" wire:click="register_account" />
                        @endif

                        @if ($isStaffInvitation)
                            <p class="text-center text-sm text-gray-600 mt-4">{{ trans('admin.already_have_account') }} <a
                                    href="{{ route('signIn', ['redirectTo' => $redirectTo]) }}"
                                    class="text-indigo-600 hover:text-indigo-500">{{ trans('generic.sign_in') }}</a>
                            </p>
                            <p class="text-center text-xs text-gray-500 mt-2">
                                {{ trans('admin.registration_accept_invitation') }}
                            </p>
                        @else
                            <p class="text-center text-sm text-gray-600 mt-4">
                                {{ trans('landing.already_have_account') }}
                                <a href="{{ route('signIn', ['redirectTo' => $redirectTo]) }}"
                                    class="text-primary! font-bold">{{ trans('generic.sign_in') }}</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>