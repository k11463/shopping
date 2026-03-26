import { defineStore } from "pinia";

export const useSearchStore = defineStore("search", {
    state: () => ({
        searchKey: "",
    }),

    actions: {
        setSearchKey(val) {
            this.searchKey = val;
        },
        getSearchKey() {
            return this.searchKey;
        },
        clearSearch() {
            this.searchKey = "";
        },
    },
});
