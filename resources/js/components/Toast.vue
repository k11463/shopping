<template>
    <transition name="slide-down">
        <div
            v-if="show"
            class="fixed top-5 left-0 right-0 z-[100] flex justify-center pointer-events-none"
        >
            <div
                class="border-l-4 shadow-2xl rounded-r-lg px-6 py-4 flex items-center gap-3 min-w-[300px] transition-all duration-300"
                :class="
                    isError
                        ? 'bg-white border-red-500'
                        : 'bg-white border-green-500'
                "
            >
                <div
                    :class="isError ? 'bg-red-100' : 'bg-green-100'"
                    class="p-1.5 rounded-full"
                >
                    <svg
                        v-if="isError"
                        class="w-5 h-5 text-red-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>

                    <svg
                        v-else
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
                    <p class="text-sm text-gray-800">
                        {{ content }}
                    </p>
                </div>
            </div>
        </div>
    </transition>
</template>

<script setup>
import { ref } from "vue";

const show = ref(false);
const content = ref("");
const isError = ref(false);
let timer = null;

const Show = (showedContent, isErrorMsg = false, time = 2000) => {
    if (timer) clearTimeout(timer);

    content.value = showedContent;
    isError.value = isErrorMsg;
    show.value = true;

    timer = setTimeout(() => {
        show.value = false;
        content.value = "";
    }, time);
};

defineExpose({
    Show,
});
</script>
