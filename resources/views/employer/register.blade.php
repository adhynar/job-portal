@extends('layouts.main')

@section('title', 'Register Employer')

@section('body')
    <div class="w-screen bg-slate-100">
        <!-- Header -->
        <x-header-section>
            <div class="mx-7 flex items-center">
                <a href="#">
                    <x-button mode="outline">LOGIN</x-button>
                </a>
            </div>
        </x-header-section>

        <!-- Content -->
        <div class="w-full flex flex-col items-center">
            <x-login-container>
                <x-slot:title>
                    Post Your Jobs!
                </x-slot:title>

                <div class="mb-5 bg-white p-3 rounded-2xl">
                    <div class="w-full">
                        <form action="" class="w-full flex flex-col items-center">
                            <div class="col-span-full w-4/5">
                                <div class="my-5">
                                    <x-input-field id="name" type="text" name="name" placeholder="Enter Name" autocomplete="" />
                                </div>
                                <div class="my-5">
                                    <x-input-field id="email" type="text" name="email" placeholder="Your Email" autocomplete="" />
                                </div>
                                <div class="my-5">
                                    <x-input-field id="password" type="password" name="password" placeholder="Create Password" autocomplete="" />
                                </div>
                                <div>
                                    <x-telephone-section>
                                        <x-telephone-input id="phone" type="phone" name="phone" placeholder="Phone Number" autocomplete="" />
                                    </x-telephone-section>
                                </div>
                                <div class="my-2 w-full flex flex-col items-center">
                                    <x-button type="submit" mode="fill">SIGN UP</x-button>
                                </div>
                            </div>
                        </form>
                        <div class="my-2">
                            <p class="text-center font-bold text-base">Are you an <x-text-link href="">Job Seeker</x-text-link>?</p>
                        </div>
                        <div class="my-5">
                            <p class="text-center font-bold text-base">By creating an account here, I understand and agree to the <x-text-link href="#">Term of Service</x-text-link></p>
                        </div>
                    </div>
                </div>

                <x-slot:footbar>
                    <div class="w-full flex flex-col items-center gap-2">
                        <p class="text-base font-bold text-center">Already have an account? <x-text-link href="">Login</x-text-link></p>
                        <p class="text-center text-base text-slate-500 font-bold">or</p>
                        <x-google-auth href="#">Sign up with Google</x-google-auth>
                    </div>
                </x-slot:footbar>
            </x-login-container>  
        </div>
    </div>
@endsection