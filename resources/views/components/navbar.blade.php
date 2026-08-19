    <!-- An unexamined life is not worth living. - Socrates -->
    <nav
        class="fixed top-0 left-0 z-50 flex justify-center items-center w-full transition-all duration-300 py-4 shadow-md bg-white">
        <div class="flex h-full gap-44 w-8/12 justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo/kalkuta-logo.webp') }}" alt="Logo Kalkuta"
                    class="h-14 w-14 object-contain rounded-full">
                <span class=" font-bold text-2xl font-jakarta text-primary">KALKUTA</span>

            </div>
            <div class="hidden md:flex items-center gap-12">
                @foreach ($menus as $menu)
                    <x-navlink :route="$menu['route']">
                        {{ $menu['name'] }}
                    </x-navlink>
                @endforeach

            </div>
            <a href="" class="py-3 px-8 bg-primary rounded-xl text-white font-jakarta font-medium text-lg">
                Start Your Trip
            </a>
        </div>

    </nav>
