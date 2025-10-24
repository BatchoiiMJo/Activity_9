@extends('layouts.app')

@section('content')
<main class="bg-gray-100 text-gray-800 leading-relaxed w-full max-w-6xl mx-auto p-5 font-sans">
    <div class="mt-5 ml-4">
        <a href="/" class="group inline-flex items-center text-laravel-red font-medium hover:text-laravel-light transition-colors duration-200">
            <span class="mr-2 transform transition-transform duration-200 group-hover:-translate-x-1">←</span>
            <span>Back to Home</span>
        </a>
    </div>
    
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-card p-5 my-5 text-center">
            <h2 class="text-2xl font-semibold text-dark-blue mb-4">My Bio Data</h2>
            
            <div class="bg-blue-50 rounded-lg p-4 max-w-3xl mx-auto text-left">
                <p class="py-2 border-b border-dashed border-blue-200 last:border-0">
                    <span class="text-blue-600 font-semibold w-32 inline-block">Name:</span> Mylin Jo Lura
                </p>
                <p class="py-2 border-b border-dashed border-blue-200 last:border-0">
                    <span class="text-blue-600 font-semibold w-32 inline-block">Age:</span> 32 years old
                </p>
                <p class="py-2 border-b border-dashed border-blue-200 last:border-0">
                    <span class="text-blue-600 font-semibold w-32 inline-block">Address:</span> Carlatan, City of San Fernando, La Union
                </p>
                <p class="py-2 border-b border-dashed border-blue-200 last:border-0">
                    <span class="text-blue-600 font-semibold w-32 inline-block">Occupation:</span> System Developer
                </p>
                <p class="py-2">
                    <span class="text-blue-600 font-semibold w-32 inline-block">Email:</span> mylinjo.lura@lorma.edu
                </p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-card p-5 my-5">
            <h2 class="text-xl font-semibold text-dark-blue border-b-2 border-gray-200 pb-2 mb-4">Hobbies</h2>
            <ol class="list-decimal pl-6 space-y-2 text-gray-700">
                <li>Coding</li>
                <li>Playing Games</li>
                <li>Reading Manga</li>
            </ol>
        </div>

        <div class="bg-white rounded-lg shadow-card p-5 my-5">
            <h2 class="text-xl font-semibold text-dark-blue border-b-2 border-gray-200 pb-2 mb-4">Skills</h2>
            <ul class="list-disc pl-6 space-y-2 text-gray-700">
                <li>HTML</li>
                <li>CSS</li>
                <li>JavaScript</li>
                <li>PHP</li>
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow-card p-5 my-5">
            <h2 class="text-xl font-semibold text-dark-blue border-b-2 border-gray-200 pb-2 mb-4">Education</h2>
            <div class="overflow-x-auto">
                <table class="w-full shadow-table rounded-lg overflow-hidden">
                    <thead>
                        <tr class="bg-blue-600 text-white uppercase text-sm tracking-wider">
                            <th class="px-4 py-3 text-left">Level</th>
                            <th class="px-4 py-3 text-left">School</th>
                            <th class="px-4 py-3 text-right">Year Graduated</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                            <td class="px-4 py-3 font-medium text-gray-900">Elementary</td>
                            <td class="px-4 py-3 text-gray-700">Lorma School</td>
                            <td class="px-4 py-3 text-gray-600">2007</td>
                        </tr>
                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                            <td class="px-4 py-3 font-medium text-gray-900">High School</td>
                            <td class="px-4 py-3 text-gray-700">Lorma Special Science High</td>
                            <td class="px-4 py-3 text-gray-600">2011</td>
                        </tr>
                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                            <td class="px-4 py-3 font-medium text-gray-900">College</td>
                            <td class="px-4 py-3 text-gray-700">Lorma Colleges</td>
                            <td class="px-4 py-3 text-gray-600">2015</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>  
</main>
@endsection

@push('styles')
<style>
    .shadow-card {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    .shadow-table {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
</style>
@endpush