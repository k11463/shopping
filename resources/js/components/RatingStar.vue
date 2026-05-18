<template>
    <div class="star-rating" :style="{ fontSize: size + 'px' }">
        <div class="stars-outer">
            <!-- 底層：5顆空心星 -->
            <font-awesome-icon
                :icon="['far', 'star']"
                v-for="i in 5"
                :key="'out' + i"
            />

            <!-- 上層：5顆實心星 (由寬度裁切) -->
            <div
                class="stars-inner"
                :style="{
                    width: (rating / 5) * 100 + '%',
                }"
            >
                <font-awesome-icon
                    :icon="['fas', 'star']"
                    v-for="i in 5"
                    :key="'in' + i"
                />
            </div>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    rating: {
        type: Number,
        default: 0.0,
    },
    size: {
        type: Number,
        default: 18,
    },
});
</script>

<style scoped>
.star-rating {
    display: inline-block;
    /* font-size: 18px; */
    color: #bf0000;
}

.stars-outer {
    position: relative;
    display: inline-block;
    white-space: nowrap;
}

.stars-inner {
    position: absolute;
    top: 0;
    left: 0;
    white-space: nowrap;
    overflow: hidden; /* 關鍵：裁切掉多出的實心星 */
    transition: width 0.3s ease;
}
</style>
