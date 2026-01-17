<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixel Position</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>
<body class="bg-black text-white pb-10">

    
    <div class="px-10">
        <nav class="flex justify-between items-center py-4 border-b border-white/10">
    
            <div>
                <a href="/">
                    <img class="main_logo" src="{{ Vite::asset('resources/images/logo.png') }}" />
                </a>
            </div>
    
            <div class="space-x-6 font-bold">
                <a href="#">Jobs</a>    
                <a href="#">Careers</a>    
                <a href="#">Salaries</a>    
                <a href="#">Companies</a>    
            </div>
            
            @auth
                <div class="gap-10">
                    <x-link href="/jobs/create">Post a job</x-link>
                    <form action="/logout" method="POST">
                        @csrf
                        @method('DELETE')
                        <x-forms.button type="submit">Logout</x-forms.button>
                    </form>
                </div>
            @endauth

            @guest
                <div class="gap-10">
                    <x-link href="/login">Login</x-link>
                    <x-link href="/register">Sign Up</x-link>
                </div>
            @endguest
    
        </nav>


        <main class="mt-10 max-w-[986px] mx-auto">
            {{ $slot }}
        </main>
    </div>

    
</body>
</html>