@extends("base")

@section('title', "se connecter")
@section('content')
    <div class="flex justify-center items-center max-h-screen mt-10 height-screen text-center" >
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Erreur de connexion! </strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
            
        @endif
        <form action="{{route('login.submit')}}" method="post" class="bg-gray-100 p-8 rounded-lg shadow-md w-full sm:w-96 justify-center mr-auto ml-auto">
            @csrf
            <h2 class="text-2xl font-bold mb-4 text-center">Se connecter</h2>
            <div class="mb-4">
                <label for="email" class="block text-gray-700">Email</label>
                <input type="email" name="email" id="email" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300" required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="password" class="block text-gray-700">Mot de passe</label>
                <input type="password" name="password" id="password" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300" required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    
                @enderror
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition duration-200">Se connecter</button>
                <p class="mt-4 text-sm">Vous n'avez pas de compte ? <a href="{{route('register')}}" class="text-blue-500 hover:underline">S'inscrire</a></p>
        </form>
@endsection