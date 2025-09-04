<div class="relative">

    <style>
        .view-height {
            height: 100vh;
        }

        /* Small screen heights (e.g. small laptops, landscape phones) */
        @media screen and (max-height: 600px) {
            .view-height {
                height: 150vh !important;
            }
        }

        /* Medium height (typical laptops) */
        @media screen and (min-height: 601px) and (max-height: 800px) {
            .view-height {
                height: 110vh !important;
            }
        }

        /* Taller screens (desktops, portrait tablets) */
        @media screen and (min-height: 801px) and (max-height: 1000px) {
            .view-height {
                height: 100vh !important;
            }
        }

        /* Very tall screens (large monitors) */
        @media screen and (min-height: 1001px) {
            .view-height {
                height: 100vh !important;
            }
        }
    </style>

    <img src="/images/homepage/about.png" class="view-height w-[100vw]! object-cover" />
    <div class="absolute inset-0">
        <div class="flex">
            <div class="flex-1"></div>
            <div class="lg:flex-1 md:flex-2 relative">
                <img src="/images/brand/curved-white.png"
                    class="view-height w-[100vw]! object-x-contain bg-white lg:bg-transparent md:bg-transparent" />
                <div class="absolute inset-0 flex flex-col justify-center items-center lg:pl-20 md:pl-20">
                    <div class="flex flex-col justify-center space-y-8 max-w-[400px]">
                        <div class="h-[{{ config('app.header_height') }}]!"></div>
                        <div class="flex flex-col items-center">
                            <img src="/images/brand-identity-colored.png"
                                class="w-[100px]! h-[100px]! object-contain" />
                            <h2 class="text-center text-xl">Sign In</h2>
                            <p class="text-center">Sign in to manage your account</p>
                        </div>

                        {{-- Existing message system (keep as is) --}}
                        @if (!empty(request()->query('message')))
                            <x-status-card status="{{ request()->query('messageType') }}"
                                message="{{ trans('auth.' . request()->query('message')) }}" />
                        @endif

                        {{-- Staff invitation messages (only show when relevant) --}}
                        @if ($staffLoginMessage)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-green-800">{{ $staffLoginMessage }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($email && session('success') && str_contains(session('success'), 'Invitation accepted'))
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-blue-800">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif


                        <x-form.text-field placeholder="{{ trans('generic.type_here') }}"
                            label="{{ trans('generic.email') }}" type="email" wire:model='email' />

                        @if ($email_unverified)
                            <p wire:click="verify_email('{{ $email }}')" class="cursor-pointer "
                                style="
                                            text-decoration: underline; 
                                            font-size: 0.75rem; 
                                            width: 100%; 
                                            text-align: left;">
                                <span wire:loading.remove wire:target="verify_email('{{ $email }}')">
                                    {{ trans('auth.resend_verification_mail') }}
                                </span>
                                <span wire:loading wire:target="verify_email('{{ $email }}')">
                                    {{ trans('generic.loading') }}...</span>
                            </p>
                        @endif

                        <x-form.text-field placeholder="{{ trans('generic.type_here') }}"
                            label="{{ trans('generic.password') }}" type="password" wire:model="password"
                            buttonLabel="{{ trans('generic.show') }}" buttonClass="toggle-password fill"
                            class="password-input" />

                        <script>
                            const togglePasswords = document.getElementsByClassName('toggle-password');
                            console.log(document.getElementsByClassName('toggle-password'))
                            Array.from(togglePasswords).forEach((button, index) => {
                                button.addEventListener("click", function(element) {

                                    const passwordInputs = document.getElementsByClassName('password-input');
                                    let passwordInput = passwordInputs[index];

                                    const input = this.previousElementSibling; // Assuming the input is before the button
                                    if (passwordInput.type === 'password') {
                                        passwordInput.setAttribute('type', 'text');
                                        button.innerText = "{{ trans('generic.hide') }}"; // Change button text
                                    } else {
                                        passwordInput.setAttribute('type', 'password');
                                        button.innerText = "{{ trans('generic.show') }}"; // Change button text
                                    }
                                });
                            });
                        </script>
                        {{-- <div class="flex items-center justify-between">
                            <div class="form-check flex items-center gap-2">
                            </div>
                            <a href="#" class=" text-gray-600 hover:text-indigo-500" data-bs-toggle="modal"
                                data-bs-target="#forgotModal">{{ trans('landing.forgot_password') }}</a>
                        </div> --}}
                        <div class="form-group">
                            <x-form.button label="{{ trans('generic.sign_in') }}"
                                buttonClass="fill w-full text-center justify-center" type="submit"
                                wire:target='login_account' wire:click='login_account' />
                        </div>


                        <div class="flex items-center gap-4">
                            <div class="flex-1 h-[1px]! w-full bg-black opacity-15"></div>
                            <span class="opacity-50">or continue using</span>
                            <div class="flex-1 h-[1px]! w-full bg-black opacity-15"></div>
                        </div>
                        <div>
                            <div class="g-signin2" data-onsuccess="onSignIn" data-type="standard" data-shape="round"
                                data-theme="outline" data-text="signin_with" data-size="large"
                                data-logo_alignment="left"></div>
                            <script>
                                function onSignIn(googleUser) {
                                    var profile = googleUser.getBasicProfile();
                                    console.log('ID: ' + profile.getId()); // Do not send to your backend! Use an ID token instead.
                                    console.log('Name: ' + profile.getName());
                                    console.log('Image URL: ' + profile.getImageUrl());
                                    console.log('Email: ' + profile.getEmail()); // This is null if the 'email' scope is not present.
                                }
                            </script>
                        </div>
                        <p class="text-center">By signing in or creating an account, you agree with our
                            <a target="_blank" href="https://www.nofaresorts.com/ver/tr/en-terms-conditions.html"
                                class="text-primary! font-bold">Terms & Conditions and Privacy
                                Statement
                            </a>
                        </p>
                        <p class="text-center text text-gray-600 mt-4">{{ trans('landing.not_member_yet') }}
                            <a href="{{ route('signUp', ['redirectTo' => $redirectTo]) }}"
                                class="text-primary! font-bold">{{ trans('generic.sign_up') }}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
