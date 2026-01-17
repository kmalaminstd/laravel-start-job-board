<x-layout>
    <x-page-heading>
        Register
    </x-page-heading>

    <x-forms.form action="/register" method="POST" enctype="multipart/form-data">


        <div>
            <x-forms.input-label>Your Name:</x-forms.input-label>
            <x-forms.input type="text" name="name" class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
        </div>

        <div>
            <x-forms.input-label>Email:</x-forms.input-label>
            <x-forms.input type="email" name="email" class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
        </div>

        <div>
            <x-forms.input-label>Password:</x-forms.input-label>
            <x-forms.input type="password" name="password" class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
        </div>

        <div>
            <x-forms.input-label>Confirm Passwrod:</x-forms.input-label>
            <x-forms.input type="password" name="password_confirmation" class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
        </div>

        <div class="my-5">
            <hr />
        </div>

        <div>
            <x-forms.input-label>Employer Name:</x-forms.input-label>
            <x-forms.input type="text" name="employer_name" class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
        </div>

        <div>
            <x-forms.input-label>Employer logo:</x-forms.input-label>
            <x-forms.input type="file" name="logo" class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
        </div>

        <x-forms.button>Submit</x-forms.button>
    </x-forms.form>
</x-layout>