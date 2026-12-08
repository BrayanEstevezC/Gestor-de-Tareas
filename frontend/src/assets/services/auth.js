
import axios from 'axios';
import api from './api';

const auth = {
    async csrf() {
        await axios.get(
            'http://localhost:8001/sanctum/csrf-cookie',
            {
                withCredentials: true,
            }
        );
    },

    async register(data) {
        await this.csrf();
        return api.post('/register', data);
    },

    async login(data) {
        await this.csrf();
        return api.post('/login', data);
    },

    async user() {
        return api.get('/user');
    },

    async logout() {
        return api.post('/logout');
    },
};

export default auth;
