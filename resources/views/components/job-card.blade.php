@props(["job"])

<div class="p-4 bg-white/5 rounded-xl flex flex-col items-center border border-transparent hover:border-blue-800 transition-colors duration-300 group">
    <div class="self-start font-medium">{{ $job->employer->name }}</div>

    <div class="text-center font-bold py-5">
        <h3 class="group-hover:text-blue-600">{{ $job->name }}</h3>
        <p>{{ $job->schedule }} - From ${{ $job->salary }}</p>
    </div>

    <div class="flex justify-between items-center w-full">
        <div>
            @foreach ($job->tags as $tag)
                <x-tag size="small" :$tag />
            @endforeach
        </div>

        <x-employer-logo :width="42" :employer="$job->employer" />
    </div>
</div>
