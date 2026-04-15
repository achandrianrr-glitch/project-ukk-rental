import { defineStore } from "pinia";
import { router } from "@inertiajs/vue3";
import { ref } from "vue";

export const useWishlistStore = defineStore("wishlist", () => {
    const productIds = ref([]);

    const setWishlist = (ids = []) => {
        productIds.value = Array.isArray(ids)
            ? ids.map((id) => Number(id))
            : [];
    };

    const isWishlisted = (productId) => {
        return productIds.value.includes(Number(productId));
    };

    const toggle = (productId) => {
        return new Promise((resolve, reject) => {
            const currentId = Number(productId);

            router.post(
                route("wishlist.toggle"),
                { product_id: currentId },
                {
                    preserveScroll: true,
                    preserveState: true,
                    onSuccess: (page) => {
                        const flash = page?.props?.flash || {};
                        const flashWishlist = flash?.wishlist || null;

                        if (
                            flashWishlist &&
                            Number(flashWishlist.product_id) === currentId
                        ) {
                            if (Boolean(flashWishlist.wishlisted)) {
                                if (!productIds.value.includes(currentId)) {
                                    productIds.value = [
                                        ...productIds.value,
                                        currentId,
                                    ];
                                }
                            } else {
                                productIds.value = productIds.value.filter(
                                    (id) => id !== currentId,
                                );
                            }

                            resolve({
                                wishlisted: Boolean(flashWishlist.wishlisted),
                                flash,
                            });
                            return;
                        }

                        if (productIds.value.includes(currentId)) {
                            productIds.value = productIds.value.filter(
                                (id) => id !== currentId,
                            );

                            resolve({
                                wishlisted: false,
                                flash,
                            });
                            return;
                        }

                        productIds.value = [...productIds.value, currentId];

                        resolve({
                            wishlisted: true,
                            flash,
                        });
                    },
                    onError: (errors) => {
                        reject(errors);
                    },
                },
            );
        });
    };

    return {
        productIds,
        setWishlist,
        isWishlisted,
        toggle,
    };
});
