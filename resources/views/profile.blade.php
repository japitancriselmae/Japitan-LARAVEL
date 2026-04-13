<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-purple-900 p-10 font-sans">

    <x-layout>
    <div class="bg-purple-800 p-8 rounded-xl shadow-2xl text-white">
        <h1 class="text-3xl font-bold text-center mb-8 border-b-2 border-purple-400 pb-4">
            Personal Profile Generator Website
        </h1>
        
        <form action="{{ route('profile.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">
            @csrf
            
            <div class="flex flex-col">
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name" 
                    class="p-3 rounded bg-purple-700 border border-purple-500 placeholder-purple-300 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" required>
            </div>

            <div class="flex flex-col">
                <input type="number" name="age" value="{{ old('age') }}" placeholder="Age" 
                    class="p-3 rounded bg-purple-700 border border-purple-500 placeholder-purple-300 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" required>
            </div>

            <div class="flex flex-col">
                <input type="text" name="program" value="{{ old('program') }}" placeholder="Program" 
                    class="p-3 rounded bg-purple-700 border border-purple-500 placeholder-purple-300 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" required>
            </div>

            <div class="flex flex-col">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" 
                    class="p-3 rounded bg-purple-700 border border-purple-500 placeholder-purple-300 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" required>
            </div>
            
            <div class="flex flex-col">
                <select name="gender" class="p-3 rounded bg-purple-700 border border-purple-500 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" required>
                    <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div class="flex flex-col">
                <input type="text" name="hobbies" value="{{ old('hobbies') }}" placeholder="Hobbies (separated by commas)" 
                    class="p-3 rounded bg-purple-700 border {{ $errors->has('hobbies') ? 'border-red-400' : 'border-purple-500' }} placeholder-purple-300 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" required>
                @error('hobbies')
                    <span class="text-red-400 text-xs mt-1 font-bold italic">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="flex flex-col col-span-full">
                <textarea name="bio" placeholder="Short Biography" 
                    class="p-3 rounded bg-purple-700 border border-purple-500 placeholder-purple-300 text-white focus:outline-none focus:ring-2 focus:ring-pink-500" rows="3" required>{{ old('bio') }}</textarea>
            </div>
            
            <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-lg transition col-span-full shadow-lg transform active:scale-95">
                Add Profile
            </button>
        </form>

        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4 border-t border-purple-400 pt-6">
            <h2 class="text-2xl font-semibold">Generated Profiles</h2>
            <form action="{{ route('profile.clear') }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Sigurado ka nga paphaon tanan?')" 
                    class="bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-2 rounded-full shadow-md transition transform hover:-translate-y-1">
                    Clear All Profiles
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($profiles as $p)
                <div class="bg-white text-purple-900 p-6 rounded-lg shadow-xl border-l-8 border-pink-500 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-2 bg-pink-100 text-pink-600 text-xs font-bold uppercase">
                        {{ $p['gender'] }}
                    </div>
                    <h3 class="text-2xl font-bold text-purple-800 mb-2 border-b pb-1 uppercase">{{ $p['name'] }}</h3>
                    <div class="space-y-1 text-sm">
                        <p><strong>Age:</strong> {{ $p['age'] }}</p>
                        <p><strong>Program:</strong> {{ $p['program'] }}</p>
                        <p><strong>Email:</strong> <span class="text-blue-600 underline">{{ $p['email'] }}</span></p>
                        <p><strong>Hobbies:</strong> <span class="bg-purple-100 px-2 py-0.5 rounded italic">{{ $p['hobbies'] }}</span></p>
                    </div>
                    <p class="mt-4 italic text-gray-600 border-t pt-2 text-sm">"{{ $p['bio'] }}"</p>
                </div>
            @empty
                <div class="col-span-full text-center py-10 bg-purple-700 rounded-lg border-2 border-dashed border-purple-400">
                    <p class="text-purple-200 italic">No profiles added yet. Be the first one!</p>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>

</body>
</html>