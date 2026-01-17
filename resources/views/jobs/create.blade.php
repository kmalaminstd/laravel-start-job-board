<x-layout>
    <x-section-heading class="align-center">New Job</x-section-heading>

    <x-forms.form method="POST" action="/jobs">
        <div>
            <x-forms.input-label>Title</x-forms.input-label>
            <x-forms.input placeholder="CEO" name="name" />
        </div>

        <div>
            <x-forms.input-label>Salary</x-forms.input-label>
            <x-forms.input placeholder="5000" name="salary" />
        </div>

        <div>
            <x-forms.input-label>Location</x-forms.input-label>
            <x-forms.input placeholder="Florida" name="location" />
        </div>

        <div>
            <x-forms.input-label>Schedule</x-forms.input-label>
            <x-forms.select name="schedule" style="border: 1px solid #fff;">
                <option value="Full Time">Full Time</option>
                <option value="Part Time">Part Time</option>
            </x-forms.select>
        </div>

        <div>
            <x-forms.input-label>URL</x-forms.input-label>
            <x-forms.input placeholder="example.com" name="url" />
        </div>

        <div>
            <x-forms.input-label>Tags (Coma Separated)</x-forms.input-label>
            <x-forms.input placeholder="Video, editor, laracast" name="tags" />
        </div>

        <div class="flex items-center gap-8">
            <x-forms.input-label>Feature</x-forms.input-label>
            <x-forms.checkbox name="featured" />
        </div>

        <div>
            <x-forms.button>Publish</x-forms.button>
        </div>
    </x-forms.form>

</x-layout>