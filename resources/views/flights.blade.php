<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Flight Tracker - Soekarno-Hatta (CGK)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .fade-mask-left {
  mask-image: linear-gradient(to right, transparent 0%, black 70%);
  -webkit-mask-image: linear-gradient(to right, transparent 0%, black 70%);
}

.fade-mask-right {
  mask-image: linear-gradient(to left, transparent 0%, black 70%);
  -webkit-mask-image: linear-gradient(to left, transparent 0%, black 70%);
}

</style>

</head>
<body class="min-h-screen relative bg-white text-black font-sans">

<!-- Left gradient -->
<div id="gradient-left" class="fixed top-0 left-0 w-[25vw] h-full z-0 pointer-events-none">
  <div class="w-full h-[200vh] transition-all duration-1000 fade-mask-right"></div>
</div>

<!-- Right gradient -->
<div id="gradient-right" class="fixed top-0 right-0 w-[25vw] h-full z-0 pointer-events-none">
  <div class="w-full h-[200vh] transition-all duration-1000 fade-mask-left"></div>
</div>

    <!-- Main content -->
    <div class="relative z-10 max-w-6xl mx-auto px-6 py-8">
    <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
        {{-- Title --}}
         <h1 class="text-4xl font-bold tracking-tight" style="font-family: Helvetica, sans-serif;">
            ✈ Flight Tracker
            <span class="block text-2xl font-normal">Soekarno-Hatta (CGK)</span>
        </h1>

        <div class="flex justify-end text-sm text-gray-600">
    <div id="wib-clock" class="px-3 py-1 rounded bg-gray-100 shadow-inner">
        Loading WIB time...
    </div>
</div>

<div class="flex gap-4 items-center justify-end text-sm">
    @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200 transition shadow-inner text-red-600 font-medium">
                Logout ({{ Auth::user()->name }})
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
        <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a>
    @endauth
</div>


<!-- <div class="mt-4">
    <label class="text-sm font-medium">Debug Gradient Preview:</label>
    <select onchange="debugSetTimePeriod(this.value)" class="ml-2 px-2 py-1 border rounded">
        <option value="">-- Select --</option>
        <option value="morning">Morning</option>
        <option value="day">Day</option>
        <option value="evening">Evening</option>
        <option value="night">Night</option>
    </select>
</div> -->

        {{-- Refresh Info --}}
        <div class="flex items-center justify-between text-sm text-gray-600">
            <p class="flex items-center gap-1">
                {{-- Refresh Icon --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M4 4a8 8 0 1 1-1.72 4.27H1l3.22-3.22A.75.75 0 0 1 5.5 5v2.23a6 6 0 1 0 5.5-6v2a8 8 0 0 1-7 6.97z"/>
                </svg>
                Refreshing in <span id="countdown" class="font-semibold text-black">30</span> seconds...
            </p>

            <a href="{{ route('logbook.index') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#be3939] to-[#c684c6] text-white px-4 py-2 rounded shadow hover:opacity-90 transition">
                {{-- Book Icon --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M4 3a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1V8.414a1 1 0 0 0-.293-.707l-4.414-4.414A1 1 0 0 0 10.586 3H4zm1 2h4v2H5V5z"/>
                </svg>
                View Logbook
            </a>
        </div>

        {{-- Refresh Notice --}}
        <div id="refreshNotice" class="hidden text-sm text-white px-4 py-2 rounded shadow flex items-center gap-2" style="background: linear-gradient(90deg, #be3939, #c684c6);">
            {{-- Check Icon --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 0 1 0 1.414l-8 8a1 1 0 0 1-1.414 0l-4-4a1 1 0 0 1 1.414-1.414L8 12.586l7.293-7.293a1 1 0 0 1 1.414 0z" clip-rule="evenodd"/>
            </svg>
            Flight data refreshed!
        </div>

        {{-- Flight Tables --}}
        <div id="flightTables">
            @include('partials.flight-table')
        </div>
    </div>

    {{-- Refresh Script --}}
    <script>
        let countdown = 30;
        const countdownEl = document.getElementById('countdown');
        const refreshNotice = document.getElementById('refreshNotice');

        function updateCountdown() {
            countdown--;
            if (countdown <= 0) {
                fetchFlightData();
                countdown = 30;
            }
            countdownEl.textContent = countdown;
        }

        function fetchFlightData() {
            fetch('{{ route('flights.partial') }}')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('flightTables').innerHTML = html;
                    refreshNotice.classList.remove('hidden');
                    setTimeout(() => refreshNotice.classList.add('hidden'), 2000);
                })
                .catch(err => console.error('Refresh failed:', err));
        }

        setInterval(updateCountdown, 1000);
    </script>

    <!-- Modal -->
<div id="logModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md relative">
        <h2 class="text-xl font-bold mb-4">Add Note & Save Flight</h2>
        <form id="logFlightForm" method="POST" action="{{ route('logbook.store') }}">
            @csrf
            <input type="hidden" name="flight_number">
            <input type="hidden" name="airline">
            <input type="hidden" name="from">
            <input type="hidden" name="to">
            <input type="hidden" name="status">

            <label for="note" class="block mb-1 font-semibold">Note</label>
            <textarea name="note" rows="4" class="w-full border rounded p-2 mb-4" required></textarea>

            <div class="flex justify-between">
                <button type="button" onclick="closeLogModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-[#be3939] to-[#c684c6] text-white rounded">Save Flight</button>
            </div>
        </form>
    </div>
</div>


<script>
    function openLogModal(el) {
        const flightData = JSON.parse(el.dataset.flight);

        const form = document.getElementById('logFlightForm');
        for (const key in flightData) {
            const input = form.querySelector([name="${key}"]);
            if (input) input.value = flightData[key];
        }

        document.getElementById('logModal').classList.remove('hidden');
    }

    function closeLogModal() {
        document.getElementById('logModal').classList.add('hidden');
    }
</script>

<script>
    function updateWIBClock() {
        const clockElement = document.getElementById('wib-clock');
        if (!clockElement) return;

        const nowUTC = new Date();
        const wibOffset = 7 * 60; // WIB is UTC+7
        const local = new Date(nowUTC.getTime() + wibOffset * 60 * 1000);

        const hours = String(local.getUTCHours()).padStart(2, '0');
        const minutes = String(local.getUTCMinutes()).padStart(2, '0');
        const seconds = String(local.getUTCSeconds()).padStart(2, '0');

        clockElement.textContent = `WIB Time: ${hours}:${minutes}:${seconds}`;
    }

    setInterval(updateWIBClock, 1000);
    updateWIBClock(); // Run immediately on load
</script>

<script>
function matchGradientHeight() {
    const docHeight = document.documentElement.scrollHeight;
    document.querySelectorAll('#gradient-left > div, #gradient-right > div').forEach(el => {
        el.style.height = ${docHeight}px;
    });
}

window.addEventListener('resize', matchGradientHeight);
window.addEventListener('DOMContentLoaded', matchGradientHeight);
matchGradientHeight();
</script>

<script>
function getCurrentTimePeriodWIB() {
    const nowUTC = new Date();
    const utc7 = new Date(nowUTC.getTime() + (7 * 60 * 60 * 1000));
    const hour = utc7.getHours();

    if (hour >= 5 && hour < 11) return 'morning';    // 5am–11am
    if (hour >= 11 && hour < 17) return 'day';        // 11am–5pm
    if (hour >= 17 && hour < 20) return 'evening';    // 5pm–8pm
    return 'night';                                   // 8pm–5am
}

const timeGradients = {
    morning: 'linear-gradient(to bottom, #ff9a9e, #fad0c4)',
    day:     'linear-gradient(to bottom, #fbc2eb, #a6c1ee)',
    evening: 'linear-gradient(to bottom, #f093fb, #f5576c)',
    night:   'linear-gradient(to bottom, #4b6cb7, #182848)'
};

function setGradientByTime() {
    const period = getCurrentTimePeriodWIB();
    const gradient = timeGradients[period];

    const left = document.querySelector('#gradient-left > div');
    const right = document.querySelector('#gradient-right > div');

    if (left && right) {
        // Two layers: background color and white fade
        left.style.backgroundImage = 
            ${gradient},
            linear-gradient(to right, transparent, white 80%)
        ;

        right.style.backgroundImage = 
            ${gradient},
            linear-gradient(to left, transparent, white 80%)
        ;

        // Make sure blend mode is removed for stacking
        left.style.backgroundBlendMode = 'normal';
        right.style.backgroundBlendMode = 'normal';

        left.style.backgroundRepeat = 'no-repeat';
        right.style.backgroundRepeat = 'no-repeat';

        left.style.backgroundSize = '100% 100%';
        right.style.backgroundSize = '100% 100%';
    }
}


// Run on load and every 5 minutes
setGradientByTime();
setInterval(setGradientByTime, 5 * 60 * 1000);
</script>

<script>
    const timeColors = {
        morning:  ['#fbc2eb', '#a6c1ee'],
        day:      ['#f6d365', '#fda085'],
        evening:  ['#f093fb', '#f5576c'],
        night:    ['#4b6cb7', '#182848'],
    };

    window.debugSetTimePeriod = function (period) {
        if (!timeColors[period]) {
            console.warn('Invalid time period:', period);
            return;
        }

        const [leftColor, rightColor] = timeColors[period];

        // Apply to root CSS variables
        document.documentElement.style.setProperty('--gradient-left-color', leftColor);
        document.documentElement.style.setProperty('--gradient-right-color', rightColor);

        // Also update the actual background gradients immediately (in case they are not using the vars properly)
        const left = document.querySelector('#gradient-left > div');
        const right = document.querySelector('#gradient-right > div');

        if (left && right) {
            left.style.background = linear-gradient(to right, ${leftColor}, white);
            right.style.background = linear-gradient(to left, ${rightColor}, white);
        }
        window.debugSetTimePeriod = function (period) {
    if (!timeGradients[period]) {
        console.warn('Invalid time period:', period);
        return;
    }

    const left = document.querySelector('#gradient-left > div');
    const right = document.querySelector('#gradient-right > div');

    const gradient = timeGradients[period];

    if (left && right) {
        left.style.backgroundImage = 
            ${gradient},
            linear-gradient(to right, transparent, white 80%)
        ;

        right.style.backgroundImage = 
            ${gradient},
            linear-gradient(to left, transparent, white 80%)
        ;
    }
};

    };
</script>

</div>
</body>
</html>