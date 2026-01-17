@props(["job"])

<div class="p-4 bg-white/5 rounded-xl flex gap-6 border border-transparent hover:border-blue-800 transition-colors duration-300 group">

    <div>
        <x-employer-logo :width="90" :employer="$job->employer" />
    </div>

    <div class="flex-1 flex justify-between">

        <div class="flex-1">

            <a href="#" class="self-start font-medium text-gray-400">{{ $job->employer->name }}</a>
        
            <div class="font-bold py-5">
                <h3 class="font-bold text-lg group-hover:text-blue-600">{{ $job->name }}</h3>
                <p class="text-sm text-gray-400">{{ $job->schedule }} - From ${{ $job->salary }}</p>
            </div>

        </div>
    
        <div class="flex justify-between">
            <div>
                @foreach ($job->tags as $tag)
                    <x-tag size="small" :$tag />
                @endforeach
            </div>    
        </div>

    </div>

</div>
