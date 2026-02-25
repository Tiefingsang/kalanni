<nav class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- Logo -->
        <div class="text-xl font-semibold text-primary">
            Kalanni
        </div>

        <!-- Menu principal -->
        <div class="hidden md:flex space-x-8">
            <a href="{{ route('home') }}" class="hover:text-primary">Accueil</a>
            <a href="{{ route('features') }}" class="hover:text-primary">Fonctionnalités</a>
            <a href="{{ route('solutions') }}" class="hover:text-primary">Solutions</a>
            <a href="{{ route('download') }}" class="hover:text-primary">Téléchargement</a>
            <a href="{{ route('contact') }}" class="hover:text-primary">Contact</a>
        </div>

        <!-- Droite : boutons -->
        <div class="flex items-center space-x-4">
            <!-- Switch langue -->
            <div class="flex space-x-2">
                <a href="/lang/fr" class="text-sm font-semibold {{ session('locale', 'fr') == 'fr' ? 'underline' : '' }}">FR</a>
                <a href="/lang/en" class="text-sm font-semibold {{ session('locale', 'fr') == 'en' ? 'underline' : '' }}">EN</a>
            </div>

            <!-- Bouton Télécharger -->
            <a href="{{ route('download') }}" class="bg-primary text-white px-5 py-2 rounded-lg hover:bg-primaryHover transition">
                Télécharger
            </a>
        </div>

        <!-- Mobile menu button (optionnel) -->
        <div class="md:hidden">
            <button>
                <!-- icon burger -->
                <span class="text-2xl">&#9776;</span>
            </button>
        </div>

    </div>
    
</nav>


