<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <title>YangMall 羊毛商城</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>
<body class="bg-[#f7f7f7] antialiased">
    <div id="app">
        <navbar-header></navbar-header> 

        <main class="pt-4 pb-12">
            <!-- <product-list :search-word="searchKey"></product-list> -->
            <router-view></router-view>
        </main>
    </div>
</body>
</html>