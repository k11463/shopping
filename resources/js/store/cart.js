import { defineStore } from "pinia";

export const CartStore = defineStore("cart", {
    state: () => ({
        selectedItemsInCart: [],
    }),

    actions: {
        AddSelectedItem(productID) {
            const item = this.selectedItemsInCart.find(
                (id) => id === productID,
            );
            if (!item) {
                this.selectedItemsInCart.push(productID);
            }
        },
        RemoveSelectedItem(productID) {
            const item = this.selectedItemsInCart.find(
                (id) => id === productID,
            );
            if (item) {
                this.selectedItemsInCart = this.selectedItemsInCart.filter(
                    (id) => id !== productID,
                );
            }
        },
    },
    persist: {
        key: "cart",
        storage: localStorage,
        // 只允許存入以下資料 (重整後資料還在)
        pick: ["selectedItemsInCart"],
    },
});
