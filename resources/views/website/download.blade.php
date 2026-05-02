@extends('website.layouts.main')

@section('content')
    <section class="mt-16">
        <div class="text-center text-darkblue">
            <h1 class="font-medium text-[1.5rem] md:text-[3.5rem] uppercase">Download</h1>
            <p class="text-lg mt-1 text-darkBlue">Take an Incremental Approach to Modernization.</p>
        </div>
    </section>
    <section class="mt-4">
        <div class="grid grid-cols-1 justify-items-center px-4">
            <form action="" class="w-full md:w-auto" method="post">
                <div class="my-5">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-textSecondary mb-1.5">First name</label>
                            <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="first_name" placeholder="First name">
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-textSecondary mb-1.5">Last name</label>
                            <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="last_name" placeholder="Last name">
                        </div>
                    </div>
                </div>
                <div class="my-5">
                    <label for="last_name" class="block text-sm font-medium text-textSecondary mb-1.5">Email</label>
                    <input type="email" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="last_name" placeholder="you@company.com">
                </div>
                <div class="text-center mt-12">
                    <button type="submit" class="min-w-full md:min-w-56 text-base font-medium rounded-full bg-normalBlue text-white border border-border border-opacity-20 px-6 py-3">Download Case Study</button>
                </div>
            </form>
        </div>
    </section>
@endsection
