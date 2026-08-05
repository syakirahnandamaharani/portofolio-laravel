<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project['title'] }} | Project Detail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        denim: {
                            100: '#e0e7ff',
                            300: '#a5b4fc',
                            500: '#6366f1',
                            600: '#4f46e5',
                            800: '#3730a3',
                            900: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col justify-between p-6 md:p-12">

    <div class="max-w-4xl mx-auto w-full">
        <!-- Tombol Kembali -->
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-bold text-denim-900 hover:text-denim-600 transition mb-8">
            &larr; Kembali ke Portofolio
        </a>

        <!-- Main Card -->
        <div class="bg-white border-2 border-denim-900 rounded-2xl p-8 shadow-[8px_8px_0px_#1e1b4b]">
            <div class="flex items-center gap-3 mb-4">
                <span class="bg-denim-900 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                    {{ $project['category'] }}
                </span>
            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold text-denim-900 mb-4">
                {{ $project['title'] }}
            </h1>

            <p class="text-slate-600 text-lg leading-relaxed mb-6">
                {{ $project['description'] }}
            </p>

            <div class="mb-8">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">Tech Stack:</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($project['tech'] as $tech)
                        <span class="text-xs font-bold bg-denim-100 text-denim-900 border border-denim-300 px-3 py-1.5 rounded-md">
                            {{ $tech }}
                        </span>
                    @endforeach
                </div>
            </div>

            <hr class="border-slate-200 mb-6">

            <!-- Fitur Utama -->
            <div>
                <h3 class="text-lg font-bold text-denim-900 mb-4">Fitur Utama Project:</h3>
                <ul class="space-y-3">
                    @foreach($project['features'] as $feature)
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="text-denim-600 font-bold">✔</span>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Footer Simple -->
    <div class="text-center text-xs text-slate-400 mt-12">
        &copy; {{ date('Y') }} Syakirah Nanda Maharani. All rights reserved.
    </div>

</body>
</html>