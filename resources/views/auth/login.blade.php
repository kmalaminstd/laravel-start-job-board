<x-layout>
    <x-page-heading>
        Log In
    </x-page-heading>

    <x-forms.form action="/login" method="POST">


        <div>
            <x-forms.input-label>Email:</x-forms.input-label>
            <x-forms.input type="email" name="email" class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
        </div>

        <div>
            <x-forms.input-label>Password:</x-forms.input-label>
            <x-forms.input type="password" name="password" class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
        </div>

        <x-forms.button>Submit</x-forms.button>
    </x-forms.form>
</x-layout>