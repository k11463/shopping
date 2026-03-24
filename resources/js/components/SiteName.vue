<template>
    <div
        class="flex items-center gap-2 group cursor-pointer transition-opacity hover:opacity-90"
    >
        <router-link to="/">
            <div class="flex items-baseline gap-1.5">
                <h1
                    class="text-3xl font-black text-[#D71B3B] tracking-tighter antialiased font-yang"
                >
                    {{ $siteName.split(" ")[0] }}
                </h1>

                <h2
                    class="text-lg font-normal text-gray-500 tracking-wider font-yang"
                >
                    {{ $siteName.split(" ")[1] }}
                </h2>
            </div>
        </router-link>
    </div>
</template>
