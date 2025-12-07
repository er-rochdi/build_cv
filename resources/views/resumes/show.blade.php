<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $resume->title }} - CV</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">
    <!-- Public Toolbar -->
    <div class="bg-white shadow p-4 flex justify-between items-center no-print">
        <h1 class="font-bold text-lg text-gray-700">{{ $resume->title }}</h1>
        <button onclick="window.print()"
            class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 text-sm">Download PDF</button>
    </div>

    <!-- Resume Container -->
    <div class="max-w-[210mm] mx-auto bg-white shadow-lg my-8 min-h-[297mm] print:shadow-none print:m-0 print:w-full">
        @if ($resume->template && view()->exists($resume->template->view_path))
            @include($resume->template->view_path, ['resume' => $resume])
        @else
            <div class="p-10 text-center text-red-500">Template Error</div>
        @endif
    </div>

    <footer class="text-center text-gray-400 text-xs pb-4 no-print">
        Created with CV Builder
    </footer>
</body>

</html>
