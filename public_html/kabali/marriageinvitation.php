
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Our Wedding to Your Calendar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f7f3f0; }
        .btn-base {
            @apply p-4 rounded-xl text-white font-bold text-lg shadow-lg transition duration-300 ease-in-out transform hover:scale-105 w-full md:w-80;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 md:p-12 rounded-2xl shadow-2xl text-center max-w-lg w-full">
        <h1 class="text-3xl md:text-4xl font-extrabold text-pink-600 mb-2">Save the Date!</h1>
        <p class="text-gray-600 mb-8">October 3, 2025 at 6:00 PM</p>
        
        <p class="mb-6 text-gray-700">Choose your calendar app for the best experience:</p>

        <!-- 1. Universal ICS Link (Best for iPhone/Outlook) -->
        <!-- This link calls your PHP script (generate_event.php) -->
        <a 
            href="addcalender.php" 
            class="btn-base mb-4 bg-purple-700 hover:bg-purple-800 flex items-center justify-center space-x-3" 
            download>
            <!-- Using SVG for icon -->
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span>Add Calendar (ICS)</span>
        </a>

        <!-- 2. Direct Google Link (Best for Android/Chrome) -->
        <!-- UPDATED DATE/TIME: 20251003 -->
        <!--<a -->
        <!--    href="https://www.google.com/calendar/render?action=TEMPLATE&text=Wedding%20of%20[yamuna's]&dates=20251003T123000Z/20251003T163000Z&details=Ceremony%20at%206%3A00%20PM.%20%20Address%20and%20Map%20Link%3A%20[Your%20Google%20Map%20Link]&location=The%20Grand%20Chateau%2C%20123%20Event%20Lane"-->
        <!--    target="_blank"-->
        <!--    rel="noopener noreferrer"-->
        <!--    class="btn-base bg-blue-500 hover:bg-blue-600 flex items-center justify-center space-x-3">-->
            <!-- Using SVG for icon -->
        <!--    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>-->
        <!--    <span>Google Calendar (Android Compatible)</span>-->
        <!--</a>-->
        
        <p class="mt-8 text-sm text-gray-500">Note: The Google link may not include custom multiple alerts, but it guarantees the event is added immediately.</p>
    </div>

</body>
</html>
