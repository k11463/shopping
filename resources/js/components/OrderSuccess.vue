<template>
    <div
        class="fixed inset-0 z-50 flex items-center justify-center"
        v-show="show"
    >
        <!-- 半透明背景 -->
        <div class="absolute inset-0 bg-black/40" />

        <!-- 白色卡片 -->
        <div
            ref="outClickRef"
            class="relative bg-white p-8 rounded-lg shadow-xl text-center max-w-md w-full mx-4"
        >
            <template v-if="isSuccess">
                <div class="text-green-500 text-6xl mb-4">✓</div>
                <h1 class="text-2xl font-bold mb-2">付款成功！</h1>
                <p class="text-gray-500 text-sm mb-1">
                    訂單編號：{{ orderNo }}
                </p>
                <p class="text-gray-500 text-sm mb-6">
                    交易金額：NT$ {{ price }}
                </p>
            </template>

            <template v-else>
                <div class="text-red-500 text-6xl mb-4">✗</div>
                <h1 class="text-2xl font-bold mb-2">付款失敗</h1>
                <p class="text-gray-500 text-sm mb-6">{{ rtnMsg }}</p>
            </template>

            <button
                @click="show = false"
                class="bg-[#BF0000] text-white px-8 py-2 font-bold hover:bg-[#A00000] transition-colors cursor-pointer"
            >
                確定
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { useRoute } from "vue-router";
import { onClickOutside } from "@vueuse/core";

const route = useRoute();

const isSuccess = ref(false);
const orderNo = ref("");
const price = ref(0);
const rtnMsg = ref("");

const show = ref(false);
const Show = (isSuccessVal, orderNoVal, priceVal, rtnMsgVal, time = 2000) => {
    isSuccess.value = isSuccessVal;
    orderNo.value = orderNoVal;
    price.value = priceVal;
    rtnMsg.value = rtnMsgVal;
    show.value = true;
};

defineExpose({
    Show,
});

const outClickRef = ref(null);
onClickOutside(outClickRef, () => {
    show.value = false;
});
</script>
