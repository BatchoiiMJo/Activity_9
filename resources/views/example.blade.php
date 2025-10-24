@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Button to trigger modal -->
        <div class="mb-8" style="display: flex; justify-content: center;">
            <x-button onclick="document.getElementById('successModal').classList.remove('hidden')" 
                    class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
                Click Me
            </x-button>
        </div>

        <!-- Success Modal -->
        <div id="successModal" class="fixed z-50 inset-0 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" 
                     onclick="document.getElementById('successModal').classList.add('hidden')"></div>

                <!-- Modal content -->
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                <!-- Heroicon name: outline/check -->
                                <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Success!
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        You Got this! 🎉
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" 
                                onclick="document.getElementById('successModal').classList.add('hidden')"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <x-card title="First Card">
                <p class="text-gray-600">This is the content of the first card. You can put any content here.</p>
                <button class="mt-4 bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
                    Learn More
                </button>
            </x-card>

            <!-- Card 2 -->
            <x-card title="Second Card">
                <p class="text-gray-600">This is the second card with some different content.</p>
                <ul class="mt-2 list-disc list-inside">
                    <li>Feature 1</li>
                    <li>Feature 2</li>
                    <li>Feature 3</li>
                </ul>
            </x-card>

            <!-- Card 3 -->
            <x-card title="Third Card">
                <p class="text-gray-600">Another card with a different layout and more content to demonstrate the flexibility of the card component.</p>
                <div class="mt-4 flex justify-between items-center">
                    <span class="text-sm text-gray-500">Updated 2 days ago</span>
                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Active</span>
                </div>
            </x-card>
        </div>

    </div>
@endsection