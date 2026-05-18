<template>
    <div class="space-y-2">
        <!-- 當前層級節點 -->
        <div class="flex items-center group">
            <!-- 只有在有子分類時才顯示箭頭 -->
            <svg
                v-if="category.childrens && category.childrens.length > 0"
                class="w-4 h-4 text-gray-300 mr-2 transition-transform"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 9l-7 7-7-7"
                ></path>
            </svg>

            <!-- 若無子分類則留白以保持對齊 -->
            <span v-else class="w-6"></span>

            <span
                @click.stop="SelectCat(category)"
                :class="SelectedCatChangeColor"
                class="cursor-pointer hover:text-[#a00000]"
            >
                {{ category.name }}
            </span>
        </div>

        <!-- 遞迴觸發：如果存在子分類，就在帶縮排的容器內再次渲染自己 -->
        <Transition name="expand">
            <div
                v-if="
                    category.childrens &&
                    category.childrens.length > 0 &&
                    isChildOpen
                "
                class="ml-2 border-l-2 border-gray-100 pl-2 space-y-2 overflow-hidden"
            >
                <!-- 元件自我循環呼叫 -->
                <CategoryReader
                    v-for="subCategory in category.childrens"
                    :key="subCategory.id"
                    :category="subCategory"
                />
            </div>
        </Transition>
    </div>
</template>
<!-- bg-[#bf0000] hover:bg-[#a00000] -->
<script setup>
import { computed, inject, ref } from "vue";

const props = defineProps({
    category: { type: Object, required: true }, // required是限制這個變數是必須的
});

const selectedCat = inject("globalSelectedCategory");
const SelectCat = (cat) => {
    if (selectedCat) {
        selectedCat.value = cat;
    }
};

// 判斷自己要不要展開 (我只想同時只展開一個不想讓畫面太亂)
const isChildOpen = computed(() => {
    if (!selectedCat?.value) return false;

    const CheckIsChild = (currentCat, targetID) => {
        if (currentCat.id === targetID) return true;
        if (currentCat.childrens) {
            return currentCat.childrens.some((child) =>
                CheckIsChild(child, targetID),
            );
        }
        return false;
    };

    return CheckIsChild(props.category, selectedCat.value.id);
});

const SelectedCatChangeColor = computed(() => {
    return selectedCat?.value?.id === props.category.id
        ? "text-[#bf0000]"
        : "text-gray-400";
});
</script>

<style scoped>
/* 進入動畫與離開動畫的過渡時間與動態 */
.expand-enter-active,
.expand-leave-active {
    transition:
        max-height 0.3s ease-in-out,
        opacity 0.3s ease-in-out;
    max-height: 500px; /* 給一個足夠容納子層的高度 */
}

/* 初始狀態與結束狀態 */
.expand-enter-from,
.expand-leave-to {
    max-height: 0;
    opacity: 0;
}
</style>
