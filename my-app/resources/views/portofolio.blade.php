<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $data['name'] }} - Portfolio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

    <!-- Header -->
    <div class="text-center p-10 bg-white shadow">
        <h1 class="text-4xl font-bold">{{ $data['name'] }}</h1>
        <p class="text-lg text-gray-600">{{ $data['title'] }}</p>
        <p class="text-sm text-gray-400">Portfolio {{ $data['year'] }}</p>
    </div>

    <!-- Tentang Saya -->
    <section class="max-w-4xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Tentang Saya</h2>
        <p class="mb-6">{{ $data['about'] }}</p>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <h3 class="font-semibold">Skills:</h3>
                <ul class="list-disc pl-6">
                    @foreach($data['skills'] as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="font-semibold">Software:</h3>
                <ul class="list-disc pl-6">
                    @foreach($data['software'] as $soft)
                        <li>{{ $soft }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <!-- Karya -->
    <section class="bg-gray-100 p-6">
        <h2 class="text-2xl font-bold mb-4">Karya</h2>
        <h3 class="text-xl font-semibold mb-4">Desain Poster</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($data['works'] as $work)
                <div class="bg-white rounded-lg shadow p-4">
                    <img src="{{ asset('images/'.$work['image']) }}" alt="{{ $work['title'] }}" class="rounded-lg mb-4">
                    <h4 class="font-bold">{{ $work['title'] }}</h4>
                    <p class="text-gray-600 text-sm">{{ $work['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

</body>
</html>
