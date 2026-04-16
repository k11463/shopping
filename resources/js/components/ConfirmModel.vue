<template>
    <div
        v-if="open"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-[2px]"
    >
        <div
            ref="modalRef"
            class="bg-white rounded-sm max-w-[400px] w-full shadow-xl text-left p-6 md:p-8"
        >
            <div class="mb-6">
                <h3
                    class="text-lg font-bold text-gray-900 flex items-center gap-2"
                >
                    <span class="w-1 h-5 bg-[#BF0000]"></span>
                    <!-- 確認刪除商品 -->
                    {{ title }}
                </h3>
            </div>

            <div class="mb-8">
                <p class="text-gray-600 text-sm leading-6 text-center">
                    <!-- 您確定要從購物車中移除這件商品嗎？ -->
                    {{ content }}
                </p>
            </div>

            <div class="flex flex-row-reverse gap-20 justify-center">
                <button
                    @click="HandleConfirm"
                    class="px-10 py-3 bg-[#BF0000] hover:bg-[#a00000] text-white font-bold text-sm rounded-sm transition-colors tracking-wider cursor-pointer"
                >
                    確定
                </button>

                <button
                    @click="HandleClose"
                    class="px-10 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-600 font-medium text-sm rounded-sm transition-colors cursor-pointer"
                >
                    取消
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { defineEmits, defineProps, ref } from "vue";
import { onClickOutside } from "@vueuse/core";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: "",
    },
    content: {
        type: String,
        default: "",
    },
});
const emit = defineEmits(["update:open", "confirm", "close"]);

const HandleClose = () => {
    emit("update:open", false);
};

const HandleConfirm = () => {
    emit("confirm");
    HandleClose();
};

const modalRef = ref(null);
onClickOutside(modalRef, () => {
    HandleClose();
});
</script>
