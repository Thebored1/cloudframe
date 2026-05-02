<main class="bg-black text-[#d9d9d9] pt-20 lg:pt-40 pb-20 px-6 lg:px-14">
    <section>
        <div class="text-center text-darkblue">
            <h1 class="font-medium text-[1.5rem] md:text-[3.5rem] uppercase">Contact Us</h1>
        </div>
    </section>
    <section class="mt-4">
        <div class="grid grid-cols-1 justify-items-center px-4">
            <form id="comment_form" action="{{ route('contact.email') }}" class="w-full md:w-auto" method="post">
                <div class="my-5">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-textSecondary mb-1.5">First name</label>
                            <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="first_name" name="first_name" placeholder="First name" required>
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-textSecondary mb-1.5">Last name</label>
                            <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="last_name" name="last_name" placeholder="Last name" required>
                        </div>
                    </div>
                </div>
                <div class="my-5">
                    <label for="email" class="block text-sm font-medium text-textSecondary mb-1.5">Email</label>
                    <input type="email" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="email" name="email" placeholder="you@company.com">
                    <span class="validationMsg text-xs font-inter"></span>
                </div>
                <div class="my-5">
                    <label for="company_email" class="block text-sm font-medium text-textSecondary mb-1.5">Company (optional)</label>
                    <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="company_email" name="company" placeholder="you@company.com">
                </div>
                <div class="my-5">
                    <label for="phone" class="block text-sm font-medium text-textSecondary mb-1.5">Phone number (optional)</label>
                    <input type="tel" class="w-full py-2.5 px-3.5 text-base shadow-sm" id="phone" name="phone">
                </div>
                <div class="text-center mt-12">
                    <button id="contact_submit" type="submit" class="min-w-full md:min-w-56 text-base font-medium rounded-full bg-white text-black px-6 py-3">Submit</button>
                </div>
            </form>
        </div>
    </section>
</main>