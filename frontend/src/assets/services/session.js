
import { ref } from 'vue';
import auth from './auth';

const user = ref(null);
const initialized = ref(false);

const session = { user, initialized,

    async check() {
        try {
            const response = await auth.user();

            user.value = response.data.user;

            return true;
        } catch (error) {
            user.value = null;

            return false;
        } finally {
            initialized.value = true;
        }
    },

    setUser(data) {
        user.value = data;
        initialized.value = true;
    },

    clear() {
        user.value = null;
        initialized.value = true;
    },
};

export default session;
