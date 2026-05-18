<template>
    <div class="bg-[#F4F4F4] min-h-screen w-full pb-10 font-sans text-[#333]">
        <div class="bg-white/80 backdrop-blur-md sticky top-0 z-20">
            <div class="max-w-2xl mx-auto px-4 h-16 flex items-center">
                <div class="flex-1 text-center">
                    <h1
                        class="text-lg font-black tracking-[0.2em] text-gray-900"
                    >
                        評價商品
                    </h1>
                </div>
            </div>
        </div>

        <div class="max-w-2xl mx-auto px-0 sm:px-4 mt-3 space-y-3">
            <!-- 商品資訊 -->
            <div
                class="bg-white border-y sm:border border-gray-200 px-4 py-4"
                v-for="(item, itemIndex) in orderData"
            >
                <!-- <p class="text-xs text-gray-400 mb-3">
                    訂單編號：{{ orderData?.order_no }}
                </p> -->
                <div class="flex gap-3 items-center">
                    <img
                        :src="`/storage/${item.productImg}`"
                        class="w-20 h-20 border border-gray-100 object-cover rounded-sm flex-shrink-0"
                    />
                    <div class="flex-1 min-w-0">
                        <h3
                            class="text-sm font-medium line-clamp-2 text-[#333]"
                        >
                            {{ item.productTitle }}
                        </h3>
                    </div>
                </div>

                <h2 class="text-sm font-bold mb-1 mt-4">商品圖片</h2>
                <p class="text-xs text-gray-400 mb-3 mt-2">最多上傳 5 張圖片</p>

                <div class="flex flex-wrap gap-2">
                    <!-- 已上傳的圖片 -->
                    <draggable
                        v-model="item.images"
                        item-key="index"
                        class="flex flex-wrap items-center gap-4"
                        ghost-class="opacity-50"
                    >
                        <template #item="{ element, imgIndex }">
                            <div class="relative w-20 h-20">
                                <img
                                    :src="element?.previewURL"
                                    class="w-full h-full object-cover border border-gray-200 rounded-sm"
                                />
                                <button
                                    @click="removeImage(itemIndex, imgIndex)"
                                    class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-gray-700 text-white rounded-full text-xs flex items-center justify-center cursor-pointer hover:bg-gray-900"
                                >
                                    ✕
                                </button>
                            </div>
                        </template>
                    </draggable>
                    <!-- <div
                                v-for="(img, imgIndex) in item.images"
                                :key="imgIndex"
                                class="relative w-20 h-20"
                            >
                                <img
                                    :src="img.previewURL"
                                    class="w-full h-full object-cover border border-gray-200 rounded-sm"
                                />
                                <button
                                    @click="removeImage(itemIndex, imgIndex)"
                                    class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-gray-700 text-white rounded-full text-xs flex items-center justify-center cursor-pointer hover:bg-gray-900"
                                >
                                    ✕
                                </button>
                            </div> -->

                    <!-- 上傳按鈕 -->
                    <label
                        v-if="item.images.length < 5"
                        class="w-20 h-20 border-2 border-dashed border-gray-300 flex flex-col items-center justify-center cursor-pointer hover:border-[#BF0000] hover:text-[#BF0000] text-gray-400 rounded-sm transition-colors"
                    >
                        <span class="text-2xl leading-none">+</span>
                        <span class="text-[10px] mt-1">上傳圖片</span>
                        <input
                            type="file"
                            accept="image/*"
                            multiple
                            class="hidden"
                            @change="HandleImageUpload($event, itemIndex)"
                        />
                    </label>
                </div>

                <div class="flex items-center gap-3 mt-3">
                    <div class="flex gap-1">
                        <span
                            v-for="star in 5"
                            :key="star"
                            @click="item.rating = star"
                            class="cursor-pointer text-xl transition-colors"
                            :class="
                                star <= item?.rating
                                    ? 'text-[#ee4d2d]'
                                    : 'text-gray-200'
                            "
                        >
                            ★
                        </span>
                    </div>
                    <span class="text-sm text-gray-500">
                        {{ ratingText[item.rating - 1] }}
                    </span>
                </div>

                <textarea
                    v-model="item.comment"
                    placeholder="分享您的購物體驗，幫助其他買家做出更好的選擇..."
                    class="mt-2 w-full border border-gray-200 rounded-sm px-3 py-2 text-sm focus:outline-none focus:border-[#BF0000] resize-none"
                    rows="5"
                />
                <p class="text-xs text-gray-400 text-right mt-1">
                    {{ item.comment.length }} / 500
                </p>
            </div>

            <!-- 提交按鈕 -->
            <div class="px-0 sm:px-0">
                <button
                    @click="SubmitReview"
                    class="w-full bg-[#BF0000] text-white py-3 text-sm font-bold hover:bg-[#A00000] disabled:bg-gray-300 cursor-pointer transition-colors"
                >
                    提交評價
                </button>
            </div>
        </div>

        <Toast ref="toast" />
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { AuthStore } from "../../store/auth";
import Toast from "../../components/Toast.vue";
import draggable from "vuedraggable";
import axios from "axios";
import router from "../../router/index";

const toast = ref(null);

const auth = AuthStore();
const route = useRoute();
const httpHeaders = {
    headers: {
        Authorization: `${auth.token_type} ${auth.token}`,
    },
};

const orderData = ref([]);

const ratingText = ["非常不滿意", "不滿意", "普通", "滿意", "非常滿意"];

const HandleImageUpload = (e, itemIndex) => {
    const files = Array.from(e.target.files);
    const remaining = 5 - orderData.value[itemIndex].images.length;
    const toAdd = files.slice(0, remaining);

    toAdd.forEach((file) => {
        // console.log("File check:", file instanceof File, file);
        orderData.value[itemIndex].images.push({
            previewURL: URL.createObjectURL(file),
            uploadFile: file,
        });
    });
};

const removeImage = (itemIndex, imgIndex) => {
    orderData.value[itemIndex].images.splice(imgIndex, 1);
};

const validate = () => {
    return orderData.value.every(
        (item) => item.rating > 0 && item.comment.trim() !== "",
    );
};

const SubmitReview = async () => {
    if (!validate()) {
        toast.value.Show("請填寫所有商品的評分和評論", true);
        return;
    }

    const data = new FormData();
    data.append("order_id", order_id.value);
    // console.log(`Order ID: ${order_id.value}`);
    orderData.value.forEach((item) => {
        // console.log(`Product ID: ${item.product_id}`);
        data.append("product_id[]", item.product_id);
        data.append("rating[]", item.rating);
        data.append("content[]", item.comment);
        item.images.forEach((file) => {
            data.append(`images[${item.product_id}][]`, file.uploadFile);
        });
    });

    try {
        const res = await axios.post(
            "/api/order/comment/create",
            data,
            httpHeaders,
        );
        console.log(res);
        router.back();
    } catch (err) {
        if (err.response && err.response.status === 422) {
            const errors = err.response.data.errors;
            const firstError = Object.values(errors)[0][0];
            toast.value.Show(firstError, true);
        } else {
            console.error("發生錯誤：", err);
            toast.value.Show("提交失敗，請稍後再試", true);
        }
    }
};

const order_id = ref(null);

onMounted(async () => {
    try {
        const res = await axios.get(
            `/api/order/${route.params.id}`,
            httpHeaders,
        );
        console.log(res.data);
        const items = res.data.items;
        order_id.value = res.data.id;
        items.forEach((item) => {
            orderData.value.push({
                product_id: item.product.id,
                productImg: item.product.images[0].path,
                productTitle: item.product.title,
                rating: 0,
                images: [],
                comment: "",
            });
        });
    } catch (err) {
        console.log(err);
    }
});
</script>
