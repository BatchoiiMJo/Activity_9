@extends('layouts.app')

@section('content')
    <main class="bg-gray-100 text-gray-800 leading-relaxed w-full max-w-6xl mx-auto p-5 font-sans">
        <div class="max-w-4xl mx-auto px-4 py-8">
            <!-- Bio Data Section -->
            <div class="bg-white rounded-lg shadow-card p-5 my-5 text-center">
                <h2 class="text-2xl font-semibold text-dark-blue mb-4">My Bio Data</h2>
                
                <div class="bg-blue-50 rounded-lg p-4 max-w-3xl mx-auto text-left">
                    <p class="py-2 border-b border-dashed border-blue-200 last:border-0">
                        <span class="text-blue-600 font-semibold w-32 inline-block">Name:</span> {{ $name }}
                    </p>
                    <p class="py-2 border-b border-dashed border-blue-200 last:border-0">
                        <span class="text-blue-600 font-semibold w-32 inline-block">Age:</span> {{ $age }}
                    </p>
                    <p class="py-2 border-b border-dashed border-blue-200 last:border-0">
                        <span class="text-blue-600 font-semibold w-32 inline-block">Address:</span> {{ $address }}
                    </p>
                    <p class="py-2 border-b border-dashed border-blue-200 last:border-0">
                        <span class="text-blue-600 font-semibold w-32 inline-block">Occupation:</span> {{ $occupation }}
                    </p>
                    <p class="py-2">
                        <span class="text-blue-600 font-semibold w-32 inline-block">Email:</span> {{ $email }}
                    </p>
                </div>
            </div>

            <!-- Hobbies Section -->
            <div class="bg-white rounded-lg shadow-card p-5 my-5">
                <h2 class="text-xl font-semibold text-dark-blue border-b-2 border-gray-200 pb-2 mb-4">Hobbies</h2>
                <ol class="list-decimal pl-6 space-y-2 text-gray-700">
                    @foreach($hobbies as $hobby)
                        <li>{{ $hobby }}</li>
                    @endforeach
                </ol>
            </div>

            <!-- Skills Section -->
            <div class="bg-white rounded-lg shadow-card p-5 my-5">
                <h2 class="text-xl font-semibold text-dark-blue border-b-2 border-gray-200 pb-2 mb-4">Skills</h2>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    @foreach($skills as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>

            <!-- Education Section -->
            <div class="bg-white rounded-lg shadow-card p-5 my-5">
                <h2 class="text-xl font-semibold text-dark-blue border-b-2 border-gray-200 pb-2 mb-4">Education</h2>
                <div class="overflow-x-auto">
                    <table class="w-full shadow-table rounded-lg overflow-hidden">
                        <thead>
                            <tr class="bg-blue-600 text-white uppercase text-sm tracking-wider">
                                <th class="px-4 py-3 text-left">Level</th>
                                <th class="px-4 py-3 text-left">School</th>
                                <th>Year Graduated</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($education as $edu)
                            <tr class="hover:bg-blue-50 transition-colors duration-200">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $edu[0] }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $edu[1] }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $edu[2] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
                            <!-- Coding GIF -->
            <div class="mt-6 text-center p-4 bg-white rounded-lg border border-gray-100 hover:shadow-sm transition-shadow">
                <h3 class="text-lg font-medium text-gray-700 mb-2">When I'm Coding</h3>
                <div class="max-w-xs mx-auto">
                    <img 
                        src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExajlmZzkzamJtZzlkNXo5bWxhNXVzcGF4cmM0b2E1bm5jc3dvc2dxdCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/bGgsc5mWoryfgKBx1u/giphy.gif" 
                        alt="coding"
                        class="w-full h-auto rounded-lg"
                        loading="lazy"
                    >
                </div>
                <p class="mt-2 text-xs text-gray-400">Coding is so much fun! 🚀</p>
            </div>
        </div>
    </main>
@endsection
