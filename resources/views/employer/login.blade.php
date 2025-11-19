@extends('layouts.main')

@section('title', 'Login Employer')

@section('body')
    <div class="w-screen bg-slate-100">
        <!-- Header -->
        <x-header-section>
            <div class="mx-7 flex items-center">
                <a href="#">
                    <x-button mode="outline">SIGN UP</x-button>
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
                                    <x-input-field id="email" type="text" name="email" placeholder="Your Email" autocomplete="" />
                                </div>
                                <div class="my-5">
                                    <x-input-field id="password" type="password" name="password" placeholder="Create Password" autocomplete="" />
                                </div>
                                <div class="my-2 w-full flex flex-col items-center">
                                    <x-button type="submit" mode="fill">LOGIN</x-button>
                                </div>
                            </div>
                        </form>
                        <div class="my-2">
                            <div class="w-full flex flex-col items-center">
                                <x-text-link href="#">Forgot Password?</x-text-link>
                            </div>
                        </div>
                    </div>
                </div>

                <x-slot:footbar>
                    <div class="w-full flex flex-col items-center gap-2">
                        <p class="text-base font-bold text-center">Don't have an account yet? <x-text-link href="#">Sign Up</x-text-link></p>
                        <p class="text-center text-base text-slate-500 font-bold">or</p>
                        <x-google-auth href="#">Login with Google</x-google-auth>
                    </div>
                </x-slot:footbar>
            </x-login-container>  
        </div>
    </div>
@endsection