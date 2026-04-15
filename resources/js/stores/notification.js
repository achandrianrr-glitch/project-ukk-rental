import { defineStore } from "pinia";
import { ref } from "vue";

export const useNotificationStore = defineStore("notification", () => {
    const items = ref([]);
    const unreadCount = ref(0);

    const setItems = (payload = []) => {
        items.value = Array.isArray(payload) ? payload : [];
    };

    const setUnreadCount = (count = 0) => {
        unreadCount.value = Number(count || 0);
    };

    const markRead = (id) => {
        items.value = items.value.map((item) => {
            if (item.id !== id) return item;

            if (!item.is_read) {
                unreadCount.value = Math.max(0, unreadCount.value - 1);
            }

            return {
                ...item,
                is_read: true,
                read_at: item.read_at || new Date().toISOString(),
            };
        });
    };

    const markAllRead = () => {
        items.value = items.value.map((item) => ({
            ...item,
            is_read: true,
            read_at: item.read_at || new Date().toISOString(),
        }));

        unreadCount.value = 0;
    };

    return {
        items,
        unreadCount,
        setItems,
        setUnreadCount,
        markRead,
        markAllRead,
    };
});
