<!DOCTYPE html>
<html>
<head>
    <title>Магазин</title>
    <script src="{{ asset('tailwindcss.js')}}"></script>
</head>
<header class="px-10 border-b">
    <h1 class="text-2xl text-gray-700">Задача #7: Интернет-магазин с корзиной покупок </h1><br>
Описание: Веб-приложение интернет-магазина с корзиной покупок, в которой пользователь может выбирать товары и видеть итоговую сумму покупки.<br>
Критерии:<br>
    • Карточки товаров отображаются корректно.<br>
    • Процесс добавления товаров в корзину проходит гладко.<br>
    • Итоговая сумма вычисляется корректно.<br>
    • Производительность и качество кода соответствуют высоким стандартам.
</header>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Товары</h1>
        
        @if(session('message'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif
        
        <div class="mb-8">
            <a href="/cart" class="bg-blue-500 text-white px-4 py-2 rounded">
                Корзина
            </a>
        </div>

        <div class="grid grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="bg-white p-4 rounded shadow">
                    <img src="{{ $product->image }}" class="w-full h-50 object-fit mb-4">
                    <h3 class="font-bold text-lg">{{ $product->name }}</h3>
                    <p class="text-gray-650">{{ $product->price }} ₽</p>
                    <a href="/cart/add/{{ $product->id }}" 
                       class="block mt-4 bg-green-500 text-white text-center py-3 rounded">
                        В корзину
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>