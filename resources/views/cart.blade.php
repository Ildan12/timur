<!DOCTYPE html>
<html>
<head>
    <title>Корзина</title>
    <script src="{{ asset('tailwindcss.js')}}"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Корзина</h1>
        
        @if(session('message'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif
        
        <div class="mb-8">
            <a href="/" class="bg-blue-500 text-white px-4 py-2 rounded mr-2">
                Назад в магазин
            </a>
            <a href="/cart/clear" class="bg-red-500 text-white px-4 py-2 rounded">
                Очистить корзину
            </a>
        </div>
        
        @if(count($items) > 0)
            @foreach($items as $item)
                <div class="bg-white p-4 rounded shadow mb-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="font-bold">{{ $item['product']->name }}</h3>
                            <p>{{ $item['product']->price }} ₽ × {{ $item['quantity'] }} = {{ $item['total'] }} ₽</p>
                        </div>
                        <a href="/cart/remove/{{ $item['product']->id }}" 
                           class="bg-red-500 text-white px-3 py-1 rounded">
                            Удалить
                        </a>
                    </div>
                </div>
            @endforeach
            
            <div class="bg-white p-4 rounded shadow mt-8">
                <h2 class="text-xl font-bold">Итого: {{ $total }} ₽</h2>
                <button class="mt-4 bg-green-500 text-white px-6 py-2 rounded">
                    Купить
                </button>
            </div>
        @else
            <p class="text-gray-600">Корзина пуста</p>
        @endif
    </div>
</body>
</html>