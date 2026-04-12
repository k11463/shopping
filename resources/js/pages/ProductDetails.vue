<template>
    <div class="min-h-screen bg-[#F4F4F4] pb-12">
        <nav
            class="max-w-7xl mx-auto px-4 py-3 text-xs text-gray-500 flex items-center flex-wrap"
        >
            <span class="hover:underline cursor-pointer">{{ appName }}</span>
            <span class="mx-2">/</span>

            <template v-for="(category, index) in categories" :key="index">
                <span class="hover:underline cursor-pointer">{{
                    category
                }}</span>
                <span class="mx-2" v-if="index < categories.length - 1">/</span>
            </template>
        </nav>

        <main class="max-w-7xl mx-auto px-0 md:px-4">
            <!-- 商品資訊區塊 -->
            <div
                class="bg-white grid grid-cols-1 md:grid-cols-12 gap-8 p-4 md:p-8 shadow-sm rounded-sm"
            >
                <div class="md:col-span-5 space-y-4">
                    <div
                        class="aspect-square border border-gray-100 rounded-sm overflow-hidden bg-white"
                    >
                        <img
                            v-if="images.length > 0"
                            :src="`/storage/${images[focusImageIndex]?.path}`"
                            class="w-full h-full object-contain"
                        />
                    </div>

                    <div class="flex gap-2 overflow-x-auto no-scrollbar pb-2">
                        <div
                            v-for="(img, index) in images"
                            :key="index"
                            class="w-20 h-20 border p-1 cursor-pointer transition-all shrink-0"
                            :class="
                                focusImageIndex === index
                                    ? 'border-[#BF0000]'
                                    : 'border-gray-200 hover:border-[#BF0000]'
                            "
                            @click="ChangeFocusImage(index)"
                        >
                            <img
                                :src="`/storage/${img.path}`"
                                class="w-full h-full object-contain"
                            />
                        </div>
                    </div>

                    <div
                        class="flex items-center gap-6 pt-2 text-sm text-gray-600"
                    >
                        <div
                            class="flex items-center gap-2 cursor-pointer hover:text-gray-900"
                            @click="HandleCopyLink"
                        >
                            分享商品(點此獲取商品連結)
                        </div>
                    </div>
                </div>

                <div class="md:col-span-7 flex flex-col">
                    <div class="space-y-4 flex-grow">
                        <div class="space-y-2">
                            <div class="flex gap-2 items-center">
                                <span
                                    class="bg-[#BF0000] text-white text-[10px] px-1.5 py-0.5 rounded-sm"
                                    >商城</span
                                >
                                <span
                                    class="border border-[#BF0000] text-[#BF0000] text-[10px] px-1.5 py-0.5 rounded-sm"
                                    >官方旗艦店</span
                                >
                            </div>
                            <h1
                                class="text-xl md:text-2xl font-bold text-gray-800 leading-tight"
                            >
                                {{ productData?.title }}
                            </h1>

                            <div class="flex items-center gap-4 text-sm py-2">
                                <div class="flex items-center">
                                    <div
                                        class="flex items-center text-[#BF0000]"
                                        v-if="productData?.rating"
                                    >
                                        <span class="underline mr-1">{{
                                            ratingTest
                                        }}</span>
                                        <div
                                            class="flex items-center gap-0.5 rating-stars"
                                        >
                                            <template v-for="i in 5" :key="i">
                                                <svg
                                                    v-if="ratingTest >= i"
                                                    class="w-3 h-3 fill-[#ee4d2d]"
                                                    viewBox="0 0 20 20"
                                                >
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                                    />
                                                </svg>

                                                <div
                                                    v-else-if="
                                                        ratingTest > i - 1 &&
                                                        ratingTest < i
                                                    "
                                                    class="relative w-3 h-3 flex items-center justify-center shrink-0"
                                                >
                                                    <svg
                                                        class="absolute inset-0 w-full h-full fill-gray-200"
                                                        viewBox="0 0 20 20"
                                                    >
                                                        <path
                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                                        />
                                                    </svg>

                                                    <div
                                                        class="absolute inset-0 w-1/2 overflow-hidden z-10"
                                                    >
                                                        <svg
                                                            class="w-6 h-3 fill-[#ee4d2d]"
                                                            viewBox="0 0 20 20"
                                                            style="
                                                                width: 12px;
                                                                height: 12px;
                                                            "
                                                        >
                                                            <path
                                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                                            />
                                                        </svg>
                                                    </div>
                                                </div>

                                                <svg
                                                    v-else
                                                    class="w-3 h-3 fill-[#E5E7EB]"
                                                    viewBox="0 0 20 20"
                                                >
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                                    />
                                                </svg>
                                            </template>
                                        </div>
                                    </div>
                                    <div
                                        class="flex items-center text-gray-500"
                                        v-if="!productData?.rating"
                                    >
                                        尚無評分
                                    </div>
                                </div>
                                <div class="h-3 w-[1px] bg-gray-300"></div>
                                <div class="text-gray-500">
                                    <span class="text-gray-900">{{
                                        productData?.review
                                            ? productData?.review
                                            : 0
                                    }}</span>
                                    評價
                                </div>
                                <div class="h-3 w-[1px] bg-gray-300"></div>
                                <div class="text-gray-500">
                                    <span class="text-gray-900">{{
                                        productData?.sold
                                    }}</span>
                                    {{
                                        productData?.sold > 0
                                            ? "已售出"
                                            : "尚未售出"
                                    }}
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-5 rounded-sm">
                            <div class="flex items-baseline gap-3">
                                <span class="text-sm text-[#BF0000] font-bold"
                                    >NT$</span
                                >
                                <span class="text-3xl font-bold text-[#BF0000]">
                                    {{ productData?.price?.toLocaleString() }}
                                </span>
                            </div>
                        </div>

                        <div class="py-4 space-y-6 text-sm">
                            <div class="flex items-start gap-4">
                                <span class="w-20 text-gray-500 shrink-0"
                                    >運送</span
                                >
                                <div class="flex flex-col gap-2">
                                    <div
                                        class="flex items-center gap-2 text-gray-700"
                                    >
                                        <i
                                            class="fas fa-truck text-gray-400"
                                        ></i>
                                        <span>免運費</span>
                                        <span class="text-xs text-gray-400"
                                            >滿 NT$499 免運費</span
                                        >
                                    </div>
                                    <div
                                        class="flex items-center gap-2 text-gray-500 cursor-pointer hover:text-[#BF0000]"
                                    >
                                        <i
                                            class="far fa-clipboard text-gray-400"
                                        ></i>
                                        <span>查看配送資訊</span>
                                        <i
                                            class="fas fa-chevron-right text-[10px]"
                                        ></i>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 text-sm">
                                <span class="w-20 text-gray-500 shrink-0"
                                    >服務與保障</span
                                >

                                <div class="relative group w-fit">
                                    <div
                                        ref="serviceRef"
                                        @click="
                                            SetSticker(
                                                'serviceAndGuarantee',
                                                'click',
                                            )
                                        "
                                        @mouseenter="
                                            SetSticker(
                                                'serviceAndGuarantee',
                                                'hover',
                                                true,
                                            )
                                        "
                                        @mouseleave="
                                            SetSticker(
                                                'serviceAndGuarantee',
                                                'hover',
                                                false,
                                            )
                                        "
                                        class="flex items-center gap-1 text-gray-700 cursor-pointer"
                                    >
                                        <div
                                            class="flex items-center gap-1 text-[13px]"
                                        >
                                            <span>{{ appName }}</span> ·
                                            <span>正品保障</span> ·
                                            <span>15天鑑賞期</span> ·
                                            <span>安心退</span>
                                            <span
                                                class="css-arrow-down ml-2"
                                                :class="{
                                                    'is-active': isStickerOpen(
                                                        'serviceAndGuarantee',
                                                    ),
                                                }"
                                            ></span>
                                        </div>
                                    </div>

                                    <div
                                        v-show="
                                            isStickerOpen('serviceAndGuarantee')
                                        "
                                        class="absolute z-50 mt-2 animate-in fade-in zoom-in duration-150 left-0 w-[100vw] -translate-x-[110px] md:left-auto md:right-0 md:translate-x-0 md:w-[420px]"
                                    >
                                        <div
                                            class="bg-white border-y border-gray-100 shadow-2xl p-5 w-full rounded-none border-x-0 md:rounded-sm md:border-x md:max-w-[500px] md:mx-0"
                                        >
                                            <h3
                                                class="text-gray-800 font-bold mb-4"
                                            >
                                                服務與保障
                                            </h3>
                                            <div class="space-y-6 text-left">
                                                <div
                                                    class="flex gap-3 items-start"
                                                >
                                                    <i
                                                        class="text-[#BF0000] fas fa-shopping-bag mt-1"
                                                    ></i>
                                                    <div class="flex-grow">
                                                        <p
                                                            class="text-sm font-bold text-gray-800"
                                                        >
                                                            {{ appName }}
                                                        </p>
                                                        <p
                                                            class="text-xs text-gray-500 mt-1 leading-relaxed"
                                                        >
                                                            {{
                                                                appName
                                                            }}為官方品牌商或授權經銷商開設的賣場，由官方直接提供貨品及管理營運。
                                                        </p>
                                                    </div>
                                                </div>

                                                <div
                                                    class="flex gap-3 items-start"
                                                >
                                                    <i
                                                        class="text-[#BF0000] fas fa-certificate mt-1 text-sm"
                                                    ></i>
                                                    <div class="flex-grow">
                                                        <p
                                                            class="text-sm font-bold text-gray-800"
                                                        >
                                                            正品保障
                                                        </p>
                                                        <p
                                                            class="text-xs text-gray-500 mt-1 leading-relaxed"
                                                        >
                                                            假一賠二。若判定確認購買到假貨，我們將退還買家成交金額最高兩倍之款項。
                                                        </p>
                                                    </div>
                                                </div>

                                                <div
                                                    class="flex gap-3 items-start"
                                                >
                                                    <i
                                                        class="text-[#BF0000] fas fa-history mt-1 text-sm"
                                                    ></i>
                                                    <div class="flex-grow">
                                                        <p
                                                            class="text-sm font-bold text-gray-800"
                                                        >
                                                            15天鑑賞期
                                                        </p>
                                                        <p
                                                            class="text-xs text-gray-500 mt-1 leading-relaxed"
                                                        >
                                                            享有商品到貨隔日起算15天鑑賞期的權益，讓您購物無負擔，享有更優質的售後保障。
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6 pt-2 text-sm">
                            <div class="flex items-center gap-4">
                                <span class="w-20 text-gray-500 shrink-0"
                                    >數量</span
                                >

                                <div
                                    class="flex items-center border border-gray-200 rounded-sm"
                                >
                                    <button
                                        @click="if (amount > 1) amount--;"
                                        class="w-8 h-8 flex items-center justify-center border-r border-gray-200 hover:bg-gray-50 disabled:opacity-50 cursor-pointer disabled:cursor-not-allowed"
                                        :disabled="amount <= 1"
                                    >
                                        <span
                                            class="text-gray-600 font-bold text-lg leading-none"
                                            >-</span
                                        >
                                    </button>

                                    <input
                                        type="number"
                                        v-model.number="amount"
                                        class="w-12 h-8 text-center focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                    />

                                    <button
                                        @click="amount++"
                                        class="w-8 h-8 flex items-center justify-center border-r border-gray-200 hover:bg-gray-50 disabled:opacity-50 cursor-pointer disabled:cursor-not-allowed"
                                        :disabled="
                                            amount > productData?.stock - 1
                                        "
                                    >
                                        <span
                                            class="text-gray-600 font-bold text-lg leading-none"
                                            >+</span
                                        >
                                    </button>
                                </div>

                                <span class="text-gray-400 text-xs ml-2"
                                    >還剩 {{ productData?.stock ?? 1 }} 件</span
                                >
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex gap-4 pt-8"
                        v-if="auth?.user?.id !== productData?.shop.user?.id"
                    >
                        <button
                            @click="AddToCart"
                            class="flex-1 md:flex-none md:w-52 py-3.5 border border-[#BF0000] text-[#BF0000] bg-red-50 hover:bg-red-100 font-bold rounded-sm transition flex items-center justify-center cursor-pointer"
                        >
                            加入購物車
                        </button>
                        <button
                            class="flex-1 md:flex-none md:w-52 py-3.5 bg-[#BF0000] text-white hover:bg-red-700 font-bold rounded-sm shadow-md transition cursor-pointer"
                        >
                            直接購買
                        </button>
                    </div>

                    <div
                        class="border-t border-gray-100 mt-8 pt-4 flex flex-wrap gap-6 text-[11px] text-gray-500"
                    >
                        <span class="flex items-center gap-1"
                            ><i class="text-red-500 fas fa-check-circle"></i>
                            {{ appName }}</span
                        >
                        <span class="flex items-center gap-1"
                            ><i class="text-red-500 fas fa-check-circle"></i>
                            正品保障</span
                        >
                        <span class="flex items-center gap-1"
                            ><i class="text-red-500 fas fa-check-circle"></i>
                            15天鑑賞期</span
                        >
                    </div>
                </div>
            </div>
            <!-- 商品資訊區塊 -->

            <!-- 商家資訊區塊 -->
            <div
                class="max-w-7xl mx-auto mt-6 bg-white p-6 border border-gray-100 rounded-sm shadow-sm"
            >
                <div class="flex flex-col lg:flex-row gap-8">
                    <div
                        class="flex gap-4 min-w-[350px] lg:border-r lg:border-gray-100 lg:pr-8"
                    >
                        <div class="relative w-20 h-20 shrink-0">
                            <img
                                :src="`/storage/${productData?.shop?.avatar}`"
                                class="w-full h-full rounded-full border border-gray-100 object-cover"
                            />
                        </div>

                        <div class="flex flex-col justify-between py-1">
                            <div>
                                <h2 class="text-gray-800 text-base font-medium">
                                    {{ productData?.shop?.name }}
                                </h2>
                                <p class="text-gray-400 text-xs mt-1">
                                    2小時前上線
                                </p>
                            </div>

                            <div class="flex gap-2 mt-3">
                                <button
                                    class="flex items-center gap-1.5 px-3 py-1.5 border border-gray-200 text-gray-600 text-sm rounded-sm hover:bg-gray-50 cursor-pointer transition-colors"
                                >
                                    <span>查看賣場</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        ref="businessRef"
                        class="grid grid-cols-2 md:grid-cols-3 gap-y-4 gap-x-8 flex-grow py-1"
                    >
                        <!-- 營業時間 -->
                        <div class="flex justify-between items-center text-sm">
                            <div class="relative group w-48">
                                <div
                                    @click="
                                        SetSticker('businessHours', 'click')
                                    "
                                    @mouseenter="
                                        SetSticker(
                                            'businessHours',
                                            'hover',
                                            true,
                                        )
                                    "
                                    @mouseleave="
                                        SetSticker(
                                            'businessHours',
                                            'hover',
                                            false,
                                        )
                                    "
                                    class="flex items-center justify-between w-full text-gray-700 cursor-pointer text-[13px] py-2"
                                >
                                    <span class="font-medium">營業時間</span>

                                    <span
                                        class="css-arrow-down ml-auto"
                                        :class="{
                                            'is-active':
                                                isStickerOpen('businessHours'),
                                        }"
                                    ></span>
                                </div>

                                <!-- 下拉部分 -->
                                <div
                                    v-show="isStickerOpen('businessHours')"
                                    class="absolute z-50 mt-2 left-0 w-[100vw] -translate-x-[26px] md:left-1/2 md:w-[320px] md:-translate-x-1/2 md:right-auto animate-in fade-in zoom-in duration-150"
                                >
                                    <div
                                        class="bg-white border border-gray-100 shadow-2xl rounded-sm p-5 w-full md:w-auto"
                                    >
                                        <h3
                                            class="text-gray-800 font-bold mb-4 flex items-center gap-2"
                                        >
                                            <i
                                                class="text-[#BF0000] fas fa-clock text-sm"
                                            ></i>
                                            營業時間
                                        </h3>

                                        <div class="space-y-3">
                                            <div
                                                v-for="day in orderedDays"
                                                :key="day"
                                                class="flex justify-between items-center py-1 border-b border-gray-50 last:border-0"
                                            >
                                                <span
                                                    class="text-sm text-gray-600 font-medium"
                                                >
                                                    {{ weekMap[day] }}
                                                </span>

                                                <div
                                                    v-if="
                                                        productData?.shop
                                                            ?.businessHours?.[
                                                            day
                                                        ]
                                                    "
                                                    class="flex items-center gap-1 text-sm text-gray-800 tabular-nums"
                                                >
                                                    <span>{{
                                                        productData.shop
                                                            .businessHours[day]
                                                            .open
                                                    }}</span>
                                                    <span class="text-gray-400"
                                                        >-</span
                                                    >
                                                    <span>{{
                                                        productData.shop
                                                            .businessHours[day]
                                                            .close
                                                    }}</span>
                                                </div>
                                                <div
                                                    v-else
                                                    class="text-xs text-gray-400 italic"
                                                >
                                                    未設定
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- 下拉部分 -->
                            </div>
                        </div>
                        <!-- 營業時間 -->
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">商品評價</span>
                            <span class="text-[#BF0000]">129.5萬</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">商品數量</span>
                            <span class="text-[#BF0000]">405</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">回應率</span>
                            <span class="text-[#BF0000]">100%</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">加入時間</span>
                            <span class="text-[#BF0000]">9年 前</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">粉絲</span>
                            <span class="text-[#BF0000]">171.4萬</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 商家資訊區塊 -->

            <!-- 商品描述 -->
            <div
                class="max-w-7xl mx-auto mt-6 bg-white border border-gray-200 rounded-sm shadow-sm overflow-hidden"
            >
                <div
                    class="flex items-center border-b border-gray-100 px-6 py-4"
                >
                    <div class="w-1.5 h-6 bg-[#BF0000] mr-3"></div>
                    <h2 class="text-gray-800 font-bold text-xl tracking-wider">
                        商品描述
                    </h2>
                </div>

                <div class="p-8">
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 gap-y-4 mb-8 pb-8 border-b border-dashed border-gray-200"
                    >
                        <div class="flex items-start text-[14px]">
                            <span
                                class="bg-gray-100 text-gray-600 px-3 py-1 w-28 font-medium rounded-sm"
                                >品牌</span
                            >
                            <span class="ml-4 text-gray-800 py-1">{{
                                productData?.shop?.name
                            }}</span>
                        </div>
                        <div class="flex items-start text-[14px]">
                            <span
                                class="bg-gray-100 text-gray-600 px-3 py-1 w-28 font-medium rounded-sm"
                                >出貨地</span
                            >
                            <span class="ml-4 text-gray-800 py-1">台灣</span>
                        </div>
                    </div>

                    <div
                        class="prose prose-sm max-w-none text-gray-700 leading-relaxed /* 處理 HTML 內容樣式 */ [&_p]:mb-4 [&_img]:max-w-full [&_img]:rounded-md [&_img]:mx-auto"
                        v-html="productData?.description"
                    ></div>
                </div>

                <div class="bg-gray-50 px-8 py-4 border-t border-gray-100">
                    <p
                        class="text-[12px] text-gray-400 flex items-center gap-1"
                    >
                        <i class="fas fa-exclamation-circle"></i>
                        商品圖檔顏色因電腦螢幕設定差異會略有不同，以實際商品顏色為準。
                    </p>
                </div>
            </div>
            <!-- 商品描述 -->

            <!-- 彈窗 -->
            <transition name="slide-down">
                <div
                    v-if="showToast"
                    class="fixed top-5 left-0 right-0 z-[100] flex justify-center pointer-events-none"
                >
                    <div
                        class="bg-white border-l-4 border-green-500 shadow-2xl rounded-r-lg px-6 py-4 flex items-center gap-3 min-w-[300px]"
                    >
                        <div class="bg-green-100 p-1.5 rounded-full">
                            <svg
                                class="w-5 h-5 text-green-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                        </div>
                        <div>
                            {{ toastContent }}
                        </div>
                    </div>
                </div>
            </transition>
            <!-- 彈窗 -->
        </main>
    </div>
</template>

<script setup>
import { onMounted, ref, watch } from "vue";
import { useRoute } from "vue-router";
import router from "../router";
import { AuthStore } from "../store/auth";
import { onClickOutside, useWindowSize } from "@vueuse/core";
import axios from "axios";

const { width } = useWindowSize();
const auth = AuthStore();
const appName = import.meta.env.VITE_APP_NAME;
const route = useRoute();
const productData = ref(null);
const amount = ref(1);
const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};

//#region 彈窗
const showToast = ref(false);
const toastContent = ref("");
let toastTimeout = ref(null);
const Toast = (content) => {
    showToast.value = true;
    toastContent.value = content;
    if (toastTimeout.value) clearTimeout(toastTimeout.value);
    toastTimeout.value = setTimeout(() => {
        showToast.value = false;
        toastContent.value = "";
        toastTimeout.value = null;
    }, 1500);
};
//#endregion

//#region 便利貼開關用
const serviceRef = ref(null);
const businessRef = ref(null);
const stickers = ref([
    {
        name: "businessHours",
        state: false,
    },
    {
        name: "serviceAndGuarantee",
        state: false,
    },
]);
const SetSticker = (name, actionType, state = null) => {
    const isMobile = width.value <= 768;
    const target = stickers.value.find((n) => n.name === name);

    if (!target) return;

    if (isMobile && actionType === "click") {
        target.state = !target.state;
    } else if (!isMobile && actionType === "hover") {
        target.state = state;
    }
};
onClickOutside(serviceRef, () => {
    stickers.value.find((s) => s.name === "serviceAndGuarantee").state = false;
});
onClickOutside(businessRef, () => {
    stickers.value.find((s) => s.name === "businessHours").state = false;
});
const isStickerOpen = (name) => {
    return stickers.value.find((n) => n.name === name)?.state || false;
};
// onClickOutside
//#endregion

//#region 營業時間
const weekMap = {
    monday: "週一",
    tuesday: "週二",
    wednesday: "週三",
    thursday: "週四",
    friday: "週五",
    saturday: "週六",
    sunday: "週日",
};
const orderedDays = [
    "monday",
    "tuesday",
    "wednesday",
    "thursday",
    "friday",
    "saturday",
    "sunday",
];
//#endregion

//#region 複製商品連結
const HandleCopyLink = () => {
    const url = window.location.href;
    // 執行複製動作
    navigator.clipboard.writeText(url).then(() => {
        Toast("已複製商品連結");
    });
};
//#endregion

const CheckLogin = () => {
    if (auth.token === null) router.push("/login");
};
const CheckProductIsInCart = async () => {
    try {
        return new Promise((resolve) => {
            const res = axios.post(
                "/api/user/cart/check_product_in_cart",
                {
                    productID: productData.value.id,
                },
                httpHeaders,
            );
            resolve(res);
        });
    } catch (err) {
        console.log(err);
    }
};
const AddToCart = async () => {
    CheckLogin();
    try {
        await CheckProductIsInCart();
        const res = await axios.post(
            "/api/user/cart/create",
            {
                productID: productData.value.id,
                amount: amount.value,
            },
            httpHeaders,
        );
        Toast(res.data);
    } catch (err) {
        if (err.response) {
            if (err.response.status === 500) return;
            if (err.response.status === 401) router.push("/login");
            // 如果是 422 (例如後端檢查購物車已有商品)，跳後端給的訊息
            Toast(err.response.data);
            return;
        }

        if (typeof err === "string") {
            Toast(err);
        } else {
            console.error("意外錯誤:", err);
        }
    }
};

onMounted(async () => {
    // 撈取商品資料
    try {
        const res = await axios.get(`/api/product/details/${route.params.id}`);
        productData.value = res.data;
        console.log(res.data);
        CategoriesHandle();
        ImagesHandle();
    } catch (err) {
        console.log(err);
    }
});

const categories = ref([]);
const CategoriesHandle = () => {
    let cats = productData.value.category;
    while (cats) {
        // 從前方插入
        categories.value.unshift(cats.name);
        cats = cats.parents;
    }
};

const focusImageIndex = ref(0);
const images = ref([]);
const ImagesHandle = () => {
    images.value = productData.value.images;
};
const ChangeFocusImage = (index) => (focusImageIndex.value = index);
</script>

<style scoped>
/* 隱藏捲軸 */
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

/* 針對 Number Input 移除箭頭 */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
/* 基礎箭頭樣式 */
.css-arrow-down {
    display: inline-block;
    width: 6px;
    height: 6px;
    border-right: 1.5px solid #9ca3af;
    border-bottom: 1.5px solid #9ca3af;
    transform: rotate(45deg);
    transition: transform 0.2s ease;
    margin-bottom: 2px;
}

.css-arrow-down.is-active {
    transform: rotate(-135deg);
    margin-bottom: -1px;
}
</style>
