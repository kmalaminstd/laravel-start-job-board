<x-layout>
    <x-section-heading>
        @if (request('q'))
            Search Results for : {{ request('q') }}
        @else
            Search Results
        @endif
    </x-section-heading>

    <div class="mt-6 space-y-6">
        @foreach ($jobs as $job)
            <x-job-card-wide :$job />
        @endforeach
    </div>
</x-layout>