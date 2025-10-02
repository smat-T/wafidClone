<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wafid Medical Center Automation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">

    <div id="completedView" style="display:none;" class="container mx-auto px-6 py-12 max-w-2xl">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Appointment Confirmed!</h2>
                <p class="text-gray-600">Your payment has been processed</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                    <span class="text-gray-600 font-medium">Passport Number:</span>
                    <span id="confirmPassport" class="font-semibold text-gray-800"></span>
                </div>
                <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                    <span class="text-gray-600 font-medium">Medical Center:</span>
                    <span id="confirmCenter" class="font-semibold text-gray-800"></span>
                </div>
                <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                    <span class="text-gray-600 font-medium">Nationality:</span>
                    <span id="confirmNationality" class="font-semibold text-gray-800"></span>
                </div>
                <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                    <span class="text-gray-600 font-medium">Destination:</span>
                    <span id="confirmDestination" class="font-semibold text-gray-800"></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-600 font-medium">Payment Date:</span>
                    <span id="confirmDate" class="font-semibold text-gray-800"></span>
                </div>
            </div>

            <div class="mt-6">
                <button onclick="resetSession()" class="w-full bg-gray-600 text-white py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                    Start New Session
                </button>
            </div>
        </div>
    </div>

    <div id="mainView" class="container mx-auto px-6 py-8 max-w-7xl">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6">
                <h1 class="text-3xl font-bold text-white mb-2">Wafid Medical Center Automation</h1>
                <p class="text-blue-100">Get your desired medical center before making payment</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 p-6">
                <div class="space-y-6">
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-yellow-800 font-semibold">Important Notice</p>
                                <p class="text-sm text-yellow-700 mt-1">
                                    This tool checks center availability before payment to avoid unwanted assignments.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form id="automationForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Passport Number *</label>
                                                        <input type="text" id="passportNo" placeholder="e.g., AB0384848" 
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name (as on passport) *</label>
                            <input type="text" id="fullName" placeholder="e.g., John Doe" 
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Passport Image *</label>
                            <input type="file" id="passportImage" accept="image/*" 
                                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                            <div id="verificationStatus" class="mt-2 text-sm"></div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nationality *</label>
                            <input type="text" id="nationality" placeholder="e.g., Nigerian" 
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Destination Country *</label>
                            <select id="destination" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none" required>
                                <option value="">Select destination country</option>
                                <option value="Bangladesh">Bangladesh</option>
                                <option value="UAE">United Arab Emirates</option>
                                <option value="Saudi Arabia">Saudi Arabia</option>
                                <option value="Qatar">Qatar</option>
                                <option value="Kuwait">Kuwait</option>
                                <option value="India">India</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Target Medical Center *</label>
                            <select id="targetCenter" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none" required disabled>
                                <option value="">First select a destination country</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Medical centers will load based on your destination country</p>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <span class="text-sm font-semibold text-gray-700 block mb-3">Settings</span>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Max Attempts</label>
                                <input type="number" id="maxAttempts" value="50" min="1" max="200" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            </div>
                        </div>
                    </form>

                    <div id="controlButtons" class="flex gap-3">
                        <button onclick="startAutomation()" id="startBtn" 
                                class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition">
                            Start Automation
                        </button>
                        <button onclick="stopAutomation()" id="stopBtn" style="display:none;"
                                class="flex-1 bg-red-500 text-white py-3 rounded-lg font-semibold hover:bg-red-600 transition">
                            Stop
                        </button>
                        <button onclick="proceedWithPayment()" id="payBtn" style="display:none;"
                                class="flex-1 bg-green-500 text-white py-3 rounded-lg font-semibold hover:bg-green-600 transition">
                            Pay $10
                        </button>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-6 border-2 border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Status Dashboard</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span id="statusBadge" class="font-bold px-3 py-1 rounded-full text-sm bg-gray-200 text-gray-700">IDLE</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Attempts:</span>
                                <span id="attemptCount" class="font-bold text-blue-600">0/50</span>
                            </div>

                            <div id="currentCenterDiv" style="display:none;" class="flex items-center justify-between">
                                <span class="text-gray-600">Current Center:</span>
                                <span id="currentCenter" class="font-semibold text-sm text-right max-w-xs"></span>
                            </div>

                            <div id="progressBar" style="display:none;" class="mt-4">
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div id="progress" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg border-2 border-gray-200 overflow-hidden">
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                            <h3 class="text-sm font-bold text-gray-800">Activity Log</h3>
                        </div>
                        <div id="activityLog" class="h-96 overflow-y-auto p-4 space-y-2">
                            <p class="text-gray-400 text-sm text-center mt-8">No activity yet</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 text-center text-sm text-gray-600">
            <p>Tip: The system will automatically check center assignments until your target center is found.</p>
            <p class="mt-1">Once found, you can safely proceed with payment.</p>
        </div>
    </div>

<script src="js/main.js"></script>

</body>
</html>