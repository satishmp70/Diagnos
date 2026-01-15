<template>
  <div class="login-container">
    <div class="login-box">
      <h2>SaaS Super Admin</h2>
      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label>Email</label>
          <input type="email" v-model="email" required placeholder="admin@admin.com">
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" v-model="password" required>
        </div>
        <button type="submit" :disabled="loading">Login</button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router'; // Only use router, store is used implicitly via action if moved there
import { useAppStore } from '../../stores/app';
import axios from 'axios';

const email = ref('');
const password = ref('');
const loading = ref(false);
const router = useRouter();
const store = useAppStore();

const handleLogin = async () => {
    loading.value = true;
    try {
        const response = await axios.post('/api/super/login', {
            email: email.value,
            password: password.value
        });
        
        store.setToken(response.data.token, response.data.user);
        router.push('/super/dashboard');
    } catch (error) {
        alert('Login failed: ' + (error.response?.data?.message || error.message));
    } finally {
        loading.value = false;
    }
};
</script>

<style scoped>
.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: #1a202c; /* Dark background for Super Admin */
}
.login-box {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    width: 300px;
    text-align: center;
}
.form-group {
    margin-bottom: 1rem;
    text-align: left;
}
input {
    width: 100%;
    padding: 8px;
    margin-top: 4px;
}
button {
    width: 100%;
    padding: 10px;
    background-color: #3b82f6;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
button:disabled {
    opacity: 0.7;
}
</style>
