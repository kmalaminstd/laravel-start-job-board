<x-layout>

    <div class="space-y-10">

        <section>
            <div class="text-center mb-20">

                <h1 class="text-3xl mb-5 font-bold">Let's Find Your Next Job</h1>
    
                <x-forms.form action="/search">
                    <input name="q" placeholder="Web Developer...." class="bg-white/25 px-5 py-4 rounded-xl w-full max-w-xl" />
                </x-forms.form>

            </div>
        </section>

        <section>
    
            <x-section-heading>Top Jobs</x-section-heading>
    
            <div class="grid lg:grid-cols-3 gap-8 mt-6">
                @foreach ($featuredJobs as $job)
                    <x-job-card :$job />
                @endforeach
            </div>
    
    
        </section>
    
        <section>
            <x-section-heading>Tags</x-section-heading>

            <div class="mt-6 space-x-1">
                @foreach ($tags as $tag )
                    <x-tag size="base" :$tag />
                @endforeach
            </div>

        </section>
    
        <section>
            
            <x-section-heading>Recent Jobs</x-section-heading>

            <div class="mt-6 space-y-6">
                @foreach ($jobs as $job)
                    <x-job-card-wide :$job />
                @endforeach
            </div>

        </section>

    </div>


</x-layout>